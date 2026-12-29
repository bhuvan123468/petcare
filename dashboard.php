<?php
require 'bootstrap.php';
if ($role !== 'admin') go('admin_login.php');
if ($post && isset($_POST['staff_action'])) {
    $id = field('staff_id');
    switch ($_POST['staff_action']) {
        case 'create':
            if (empty(trim($_POST['password'] ?? ''))) throw new InvalidArgumentException('Enter a password.');
            queryDB('INSERT INTO staff(staff_name,email,phone_number,staff_id,password) VALUES(?,?,?,?,?)',
                [field('staff_name'),field('email'),field('phone_number'),$id,password_hash($_POST['password'],PASSWORD_DEFAULT)]);
            break;
        case 'edit':
            queryDB('UPDATE staff SET staff_name=?,email=?,phone_number=? WHERE staff_id=?',
                [field('staff_name'),field('email'),field('phone_number'),$id]);
            break;
        case 'remove':
            if (queryDB('SELECT 1 FROM appointments WHERE staff_id=?',[$id])->fetch()
                || queryDB('SELECT 1 FROM staff_ratings WHERE staff_id=?',[$id])->fetch())
                go('dashboard.php','This staff member has linked appointments or ratings.');
            queryDB('DELETE FROM staff WHERE staff_id=?',[$id]);
            break;
    }
    go('dashboard.php','Staff list updated.');
}
require 'bookings.php';
page('Admin dashboard');
?>
<h2>Staff and ratings</h2>
<?php
$team = queryDB('SELECT staff_id,staff_name,email,phone_number,
    (SELECT ROUND(AVG(rating),1) FROM staff_ratings r WHERE r.staff_id=staff.staff_id) AS score FROM staff')->fetchAll();
foreach ([[], ...$team] as $member): ?>
  <details>
    <summary><?= $member ? h($member['staff_name']).' · '.h($member['score'] ?? 'Unrated') : 'Add staff' ?></summary>
    <form method="post">
      <?php token() ?>
      <label>Staff ID<input name="staff_id" required <?= $member ? 'readonly' : '' ?> value="<?= h($member['staff_id'] ?? '') ?>"></label>
      <label>Name<input name="staff_name" required value="<?= h($member['staff_name'] ?? '') ?>"></label>
      <label>Email<input name="email" type="email" required value="<?= h($member['email'] ?? '') ?>"></label>
      <label>Phone<input name="phone_number" required value="<?= h($member['phone_number'] ?? '') ?>"></label>
      <?php if (!$member): ?>
        <label>Password<input type="password" name="password" required></label>
      <?php endif ?>
      <button class="btn" name="staff_action" value="<?= $member ? 'edit' : 'create' ?>">Save staff</button>
      <?php if ($member): ?>
        <button name="staff_action" value="remove" onclick="return confirm('Remove staff member?')">Remove</button>
      <?php endif ?>
    </form>
  </details>
<?php endforeach ?>
<h2>Appointments</h2>
<details><summary>New appointment</summary><?php bookingForm([]) ?></details>
<?php listBookings() ?>
<h2>Staff reviews</h2>
<?php foreach (queryDB('SELECT staff_name,rating FROM staff JOIN staff_ratings USING(staff_id)') as $review): ?>
  <p><?= h($review['staff_name']) ?> · <?= h($review['rating']) ?>/5</p>
<?php endforeach ?>
