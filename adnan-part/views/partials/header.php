<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?></title>
  <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
  <div class="container">
    <h1>Adnan Khan Prottoy</h1>
    <p class="subtitle">ResearchConnect | PHP MVC with mysqli</p>

    <nav>
      <?php if (!empty($_SESSION['user'])): ?>
        <a href="<?= url('dashboard') ?>" class="<?= $active === 'dashboard' ? 'active' : '' ?>">Researcher Dashboard</a>
        <a href="<?= url('co-researchers') ?>" class="<?= $active === 'co-researchers' ? 'active' : '' ?>">Co-researchers</a>
        <a href="<?= url('study-details') ?>" class="<?= $active === 'study-details' ? 'active' : '' ?>">Study Details</a>
        <span class="who"><?= e($_SESSION['user']['email']) ?> (<?= e($_SESSION['user']['role']) ?>)</span>
        <a href="<?= url('logout') ?>">Logout</a>
      <?php else: ?>
        <a href="<?= url('login') ?>" class="active">Login</a>
      <?php endif; ?>
    </nav>

    <?php if ($message = flash()): ?>
      <p class="success show flash"><?= e($message) ?></p>
    <?php endif; ?>
