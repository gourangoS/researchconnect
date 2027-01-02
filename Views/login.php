<?php include __DIR__ . '/includes/researcher_header.php'; ?>

    <?php if ($notice !== '') { ?>
      <p class="success show flash"><?php echo h($notice); ?></p>
    <?php } ?>

    <div class="layout">

      <!-- Left column: Form 1 -->
      <div class="forms">
        <form class="card validate-form" action="index.php?page=login" method="post" novalidate>
          <p class="meta">Form 1 | Login | 4 inputs</p>
          <h2>Login</h2>

          <div class="field">
            <label for="role">Role</label>
            <select id="role" name="role" class="<?php echo invalidClass($errors, 'role'); ?>" required>
              <?php echo keyOptions($roles, $old['role']); ?>
            </select>
            <?php echo fieldError($errors, 'role'); ?>
          </div>

          <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo h($old['email']); ?>" class="<?php echo invalidClass($errors, 'email'); ?>" required>
            <?php echo fieldError($errors, 'email'); ?>
          </div>

          <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" data-min="6" class="<?php echo invalidClass($errors, 'password'); ?>" required>
            <?php echo fieldError($errors, 'password'); ?>
          </div>

          <div class="check">
            <input type="checkbox" id="remember" name="remember" value="1" <?php echo $old['remember'] === '1' ? 'checked' : ''; ?>>
            <label for="remember">Remember me</label>
          </div>

          <?php if (isset($errors['login'])) { ?>
            <p class="error form-error"><?php echo h($errors['login']); ?></p>
          <?php } ?>

          <button type="submit">Submit</button>
        </form>
      </div>

      <!-- Right column -->
      <div class="side">

        <div class="card">
          <h2>Who can log in?</h2>
          <p class="note">Pick the role that matches your account.</p>
          <div class="info-item"><strong>Participant</strong><p>Browse studies and apply to join them.</p></div>
          <div class="info-item"><strong>Researcher</strong><p>Create studies and message participants.</p></div>
          <div class="info-item"><strong>Co-researcher</strong><p>Help a researcher run a study.</p></div>
          <div class="info-item"><strong>Admin</strong><p>Manage users and approve studies.</p></div>
        </div>

        <div class="card">
          <h2>Test accounts</h2>
          <p class="note">Added by <code>adnan_part.sql</code>. Password for all: <strong>password123</strong></p>
          <ul class="list">
            <li><span>researcher@example.com</span><small>Researcher</small></li>
            <li><span>admin@example.com</span><small>Admin</small></li>
            <li><span>coresearcher@example.com</span><small>Co-researcher</small></li>
            <li><span>participant@example.com</span><small>Participant</small></li>
          </ul>
        </div>

      </div>
    </div>

<?php include __DIR__ . '/includes/researcher_footer.php'; ?>
