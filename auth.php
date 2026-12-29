<?php
require 'bootstrap.php';
if ($role) go(HOMES[$role]);
page('Choose your account');
?>
<a class="btn" href="user.php">User login</a>
<a class="btn" href="user.php?signup">Sign up</a>
<a class="btn" href="staff_login.php">Staff login</a>
<a class="btn" href="admin_login.php">Admin login</a>
