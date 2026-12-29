<?php
require_once 'bootstrap.php';
if (!isset($kind)) go('auth.php');
if ($role) go(HOMES[$role]);
$signup = $kind === 'user' && isset($_GET['signup']);
[$table, $key, $id] = [
    'user'=>['users','username','username'],
    'admin'=>['admins','username','username'],
    'staff'=>['staff','email','staff_id']
][$kind];

if ($post) {
    $name = field($key);
    $password = $_POST['password'] ?? '';
    if (trim($password) === '') go('auth.php','Please enter a password.');
    if ($signup) {
        if ($password !== ($_POST['confirm'] ?? '')) go('user.php?signup','Passwords do not match.');
        queryDB('INSERT INTO users(username,email,password) VALUES(?,?,?)',
            [$name,field('email'),password_hash($password,PASSWORD_DEFAULT)]);
        go('user.php','Account created. Log in to continue.');
    }
    $row = queryDB("SELECT $id,password FROM $table WHERE $key=?",[$name])->fetch();
    if (!$row || !password_verify($password,$row['password'])) {
        go(basename($_SERVER['SCRIPT_NAME']),'Invalid login details.');
    }
    $target = $kind === 'user' ? ($_SESSION['return'] ?? HOMES[$kind]) : HOMES[$kind];
    session_regenerate_id(true);
    $_SESSION = ['role'=>$kind, 'identity'=>$row[$id]];
    go($target);
}
page($signup ? 'Create account' : ucfirst($kind).' login');
?>
<form method="post">
  <?php token() ?>
  <?php if ($kind !== 'staff'): ?>
    <label>Username<input name="username" required></label>
  <?php endif ?>
  <?php if ($kind === 'staff' || $signup): ?>
    <label>Email<input type="email" name="email" required></label>
  <?php endif ?>
  <label>Password<input type="password" name="password" required></label>
  <?php if ($signup): ?>
    <label>Confirm password<input type="password" name="confirm" required></label>
  <?php endif ?>
  <button class="btn"><?= $signup ? 'Sign up' : 'Log in' ?></button>
</form>
<?php if ($kind === 'user'): ?>
  <a href="<?= $signup ? 'user.php' : 'user.php?signup' ?>"><?= $signup ? 'Log in' : 'Create account' ?></a>
<?php endif ?>
<a href="auth.php">Switch role</a>
