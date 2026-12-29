<header class="header">
  <div class="container"><div class="header-main">
    <div class="logo"><a href="index.php"><img src="img/logo.png" alt="">Pawsome Care</a></div>
    <button type="button" class="nav-toggler js-nav-toggler" aria-label="Menu" aria-expanded="false"><span></span></button>
    <nav class="nav js-nav"><ul>
      <?php foreach (['home','about','services','pricing','contact'] as $section): ?>
        <li><a href="index.php#<?= $section ?>"><?= ucfirst($section) ?></a></li>
      <?php endforeach ?>
      <?php if (!$role): ?>
        <li><a href="auth.php">Login / Sign up</a></li>
      <?php elseif ($role === 'user'): ?>
        <li><a href="appointments.php">My appointments</a></li>
        <li><a href="rate_staff.php">Rate staff</a></li>
        <li><a href="delete_account.php">Account settings</a></li>
      <?php else: ?>
        <li><a href="<?= HOMES[$role] ?>">Dashboard</a></li>
      <?php endif ?>
      <?php if ($role): ?>
        <li><form method="post" action="logout.php"><?php token() ?>
          <button type="submit">Log out (<?= h($identity) ?>)</button>
        </form></li>
      <?php endif ?>
    </ul></nav>
  </div></div>
</header>
<script defer src="js/script.js"></script>
