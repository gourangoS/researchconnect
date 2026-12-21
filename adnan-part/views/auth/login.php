<?php
$title  = 'Login';
$active = 'login';
require __DIR__ . '/../partials/header.php';
?>

    <div class="layout">

      <!-- Left column: Form 1 -->
      <div class="forms">
        <form class="card validate-form" method="post" action="<?= url('login') ?>" novalidate>
          <p class="meta">Form 1 | Login | 4 inputs</p>
          <h2>Login</h2>

          <div class="field">
            <label for="role">Role</label>
            <select id="role" name="role" class="<?= invalid($errors, 'role') ?>" required>
              <?= options(ROLES, $old['role']) ?>
            </select>
            <?= err($errors, 'role') ?>
          </div>

          <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" class="<?= invalid($errors, 'email') ?>" required>
            <?= err($errors, 'email') ?>
          </div>

          <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" data-min="6" class="<?= invalid($errors, 'password') ?>" required>
            <?= err($errors, 'password') ?>
          </div>

          <div class="check">
            <input type="checkbox" id="remember" name="remember" value="1" <?= $old['remember'] !== '' ? 'checked' : '' ?>>
            <label for="remember">Remember me</label>
          </div>

          <?php if (isset($errors['login'])): ?>
            <p class="error form-error"><?= e($errors['login']) ?></p>
          <?php endif; ?>

          <button type="submit">Submit</button>
        </form>
      </div>

      <!-- Right column -->
      <div class="side">

        <div class="card">
          <h2>Who can log in?</h2>
          <p class="note">Pick the role that matches your account.</p>
          <?php foreach (ROLE_INFO as $role => $text): ?>
            <div class="info-item">
              <strong><?= e($role) ?></strong>
              <p><?= e($text) ?></p>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="card">
          <h2>Demo accounts</h2>
          <p class="note">Read from the <code>users</code> table. Password for all: <strong>password123</strong></p>
          <ul class="list">
            <?php foreach ($demo as $account): ?>
              <li><span><?= e($account['email']) ?></span><small><?= e($account['role']) ?></small></li>
            <?php endforeach; ?>
          </ul>
        </div>

      </div>
    </div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
