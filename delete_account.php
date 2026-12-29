<?php
require 'bootstrap.php';
requireRole('user','delete_account.php');
if ($post) {
    $hash = queryDB('SELECT password FROM users WHERE username=?',[$identity])->fetchColumn();
    if (!$hash || !password_verify($_POST['password'] ?? '',$hash))
        go('delete_account.php','Incorrect password.');
    if (queryDB('SELECT 1 FROM appointments WHERE username=?',[$identity])->fetch()
        || queryDB('SELECT 1 FROM staff_ratings WHERE username=?',[$identity])->fetch())
        go('delete_account.php','Contact an administrator about your linked appointments or ratings before deleting.');
    queryDB('DELETE FROM users WHERE username=?',[$identity]);
    $_SESSION = [];
    session_destroy();
    go('index.php');
}
page('Account settings');
?>
<details><summary>Delete account permanently</summary>
<form method="post" onsubmit="return confirm('Permanently delete this account?')">
  <?php token() ?>
  <label>Confirm password<input type="password" name="password" required></label>
  <button>Delete my account</button>
</form></details>
