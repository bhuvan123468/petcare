<?php
require 'bootstrap.php';
requireRole('user','rate_staff.php');
$staff = queryDB('SELECT staff_id,staff_name FROM staff')->fetchAll(PDO::FETCH_KEY_PAIR);
if ($post) {
    $id = field('staff_id');
    $rating = field('rating');
    if (!isset($staff[$id]) || !preg_match('/^[1-5]$/',$rating))
        throw new InvalidArgumentException('Choose staff and a rating from 1 to 5.');
    queryDB('INSERT INTO staff_ratings(staff_id,username,rating) VALUES(?,?,?)',[$id,$identity,$rating]);
    go('rate_staff.php','Rating saved.');
}
page('Rate staff');
if (!$staff) exit('No staff available.');
?>
<form method="post">
  <?php token() ?>
  <label>Staff member<select name="staff_id">
    <?php foreach ($staff as $id=>$name): ?>
      <option value="<?= h($id) ?>"><?= h($name) ?></option>
    <?php endforeach ?>
  </select></label>
  <label>Rating out of 5<input type="number" name="rating" min="1" max="5" required></label>
  <button class="btn">Submit rating</button>
</form>
