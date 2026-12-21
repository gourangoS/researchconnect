<?php require __DIR__ . '/../partials/header.php'; ?>

    <!-- Choose which study to look at -->
    <nav>
      <?php foreach (STUDIES as $name): ?>
        <a href="<?= url('study-details', ['study' => $name]) ?>" class="<?= $name === $study ? 'active' : '' ?>"><?= e($name) ?></a>
      <?php endforeach; ?>
    </nav>

    <div class="layout">

      <!-- Left column: Form 2 -->
      <div class="forms">
        <form class="card validate-form" method="post" action="<?= url('study-details', ['study' => $study]) ?>" novalidate>
          <p class="meta">Form 2 | Study Details | 5 inputs</p>
          <h2>Apply to study</h2>

          <div class="field">
            <label for="fullName">Full name</label>
            <input type="text" id="fullName" name="fullName" value="<?= e($old['fullName'] ?? '') ?>" class="<?= invalid($errors, 'fullName') ?>" required>
            <?= err($errors, 'fullName') ?>
          </div>

          <div class="field">
            <label for="phone">Phone</label>
            <input type="tel" id="phone" name="phone" value="<?= e($old['phone'] ?? '') ?>" class="<?= invalid($errors, 'phone') ?>" required>
            <?= err($errors, 'phone') ?>
          </div>

          <div class="field">
            <label for="availableDate">Available date</label>
            <input type="date" id="availableDate" name="availableDate" value="<?= e($old['availableDate'] ?? '') ?>" data-future class="<?= invalid($errors, 'availableDate') ?>" required>
            <?= err($errors, 'availableDate') ?>
          </div>

          <div class="field">
            <label for="why">Why do you want to join?</label>
            <textarea id="why" name="why" data-min="10" class="<?= invalid($errors, 'why') ?>" required><?= e($old['why'] ?? '') ?></textarea>
            <?= err($errors, 'why') ?>
          </div>

          <div class="field">
            <div class="check">
              <input type="checkbox" id="consent" name="consent" value="1" <?= !empty($old['consent']) ? 'checked' : '' ?> required>
              <label for="consent">I give my consent</label>
            </div>
            <?= err($errors, 'consent') ?>
          </div>

          <button type="submit">Submit</button>
        </form>
      </div>

      <!-- Right column -->
      <div class="side">

        <div class="card">
          <h2><?= e($study) ?></h2>
          <?php foreach ($info as $label => $value): ?>
            <div class="row"><span><?= e($label) ?></span><strong><?= e($value) ?></strong></div>
          <?php endforeach; ?>
        </div>

        <div class="card">
          <h2>Research team <span class="badge"><?= count($team) ?></span></h2>
          <p class="note">Read from the <code>co_researchers</code> table.</p>
          <?php if (!$team): ?>
            <p class="empty">No co-researchers on this study yet.</p>
          <?php else: ?>
            <ul class="list">
              <?php foreach ($team as $person): ?>
                <li><span><?= e($person['name']) ?></span><small><?= e($person['access_level']) ?></small></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>

        <div class="card">
          <h2>Applications <span class="badge"><?= count($applications) ?></span></h2>
          <?php if (!$applications): ?>
            <p class="empty">No applications yet. Submit the form to see one here.</p>
          <?php else: ?>
            <ul class="list">
              <?php foreach (array_reverse($applications) as $item): ?>
                <li><span><?= e($item['name']) ?></span><small>Available: <?= e($item['date']) ?></small></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>

      </div>
    </div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
