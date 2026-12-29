<?php
if (empty($role)) exit;
[$scope, $args] = [
    'admin'=>['1=1',[]],
    'staff'=>['staff_id=?',[$identity]],
    'user'=>['username=?',[$identity]]
][$role];

if ($post) {
    $action = field('action');
    $target = $role === 'user' ? 'appointments.php' : HOMES[$role];
    if ($action === 'cancel') {
        queryDB("DELETE FROM appointments WHERE id=? AND $scope", [field('id'), ...$args]);
        go($target,'Appointment removed.');
    }
    $tier = field('service_tier');
    $payment = field('payment_type');
    $date = field('appointment_date');
    $parsed = DateTime::createFromFormat('!Y-m-d',$date);
    if (!$parsed || $parsed->format('Y-m-d') !== $date || $date < date('Y-m-d')
        || !isset(PLANS[$tier]) || !in_array($payment,PAYMENTS,true)) {
        throw new InvalidArgumentException('Check the date, plan and payment method.');
    }
    $values = [field('full_name'),field('pet_name'),$date,$tier,
        trim($_POST['special_instructions'] ?? ''),PLANS[$tier],$payment];
    if ($action === 'create' && $role !== 'staff') {
        $owner = $role === 'admin' ? field('username') : $identity;
        if (!queryDB('SELECT username FROM users WHERE username=?',[$owner])->fetch())
            go($target,'Choose an existing customer username.');
        $staff = queryDB('SELECT staff_id FROM staff ORDER BY RAND() LIMIT 1')->fetchColumn();
        if ($staff === false) go($target,'No staff available. Please try again later.');
        queryDB('INSERT INTO appointments(full_name,pet_name,appointment_date,service_tier,
            special_instructions,price,payment_type,username,staff_id) VALUES(?,?,?,?,?,?,?,?,?)',
            [...$values,$owner,$staff]);
        go($target,'Appointment booked.');
    }
    if ($action === 'update') {
        queryDB("UPDATE appointments SET full_name=?,pet_name=?,appointment_date=?,service_tier=?,
            special_instructions=?,price=?,payment_type=? WHERE id=? AND $scope",
            [...$values,field('id'),...$args]);
        go($target,'Appointment saved.');
    }
    throw new InvalidArgumentException('Unknown appointment action.');
}

function bookingForm($item) {
    global $role;
    $editing = isset($item['id']);
    $payment = $item['payment_type'] ?? 'Cash';
    $payment = ['cash'=>'Cash','credit_card'=>'Credit Card/Debit Card'][$payment] ?? $payment;
    ?>
    <form method="post">
      <?php token() ?>
      <input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>">
      <?php if ($editing): ?>
        <input type="hidden" name="id" value="<?= h($item['id']) ?>">
      <?php elseif ($role === 'admin'): ?>
        <label>Customer username<input name="username" required></label>
      <?php endif ?>
      <label>Full name<input name="full_name" value="<?= h($item['full_name'] ?? '') ?>" required></label>
      <label>Pet name<input name="pet_name" value="<?= h($item['pet_name'] ?? '') ?>" required></label>
      <label>Date<input type="date" name="appointment_date" min="<?= date('Y-m-d') ?>"
        value="<?= h($item['appointment_date'] ?? '') ?>" required></label>
      <label>Plan<select name="service_tier">
        <?php foreach (PLANS as $key=>$price): ?>
          <option value="<?= $key ?>" <?= ($item['service_tier'] ?? '') === $key ? 'selected' : '' ?>>
            <?= ucfirst($key) ?> · ₹<?= $price ?>
          </option>
        <?php endforeach ?>
      </select></label>
      <label>Payment method<select name="payment_type">
        <?php foreach (PAYMENTS as $method): ?>
          <option <?= $payment === $method ? 'selected' : '' ?>><?= $method ?></option>
        <?php endforeach ?>
      </select></label>
      <label>Special instructions<textarea name="special_instructions"><?= h($item['special_instructions'] ?? '') ?></textarea></label>
      <button class="btn"><?= $editing ? 'Save changes' : 'Book appointment' ?></button>
    </form>
    <?php
}

function listBookings() {
    global $scope, $args;
    $items = queryDB("SELECT * FROM appointments WHERE $scope ORDER BY appointment_date DESC,id DESC",$args)->fetchAll();
    if (!$items) echo '<p>No appointments yet.</p>';
    foreach ($items as $item): ?>
      <details>
        <summary>#<?= h($item['id']) ?> · <?= h($item['pet_name']) ?> · <?= h($item['appointment_date']) ?> · ₹<?= h($item['price']) ?></summary>
        <p>Customer <?= h($item['username']) ?> · Staff <?= h($item['staff_id']) ?></p>
        <?php bookingForm($item) ?>
        <form method="post" onsubmit="return confirm('Cancel this appointment?')">
          <?php token() ?>
          <input type="hidden" name="id" value="<?= h($item['id']) ?>">
          <button name="action" value="cancel">Cancel appointment</button>
        </form>
      </details>
    <?php endforeach;
}
