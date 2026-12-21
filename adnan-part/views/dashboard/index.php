<?php require __DIR__ . '/../partials/header.php'; ?>

    <!-- Number cards (values come from the database) -->
    <div class="stats">
      <?php foreach ($stats as $label => $value): ?>
        <div class="card">
          <p class="stat-number"><?= e($value) ?></p>
          <p class="stat-label"><?= e($label) ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="layout">

      <!-- Left column: Form 5 -->
      <div class="forms">
        <form class="card validate-form" method="post" action="<?= url('dashboard') ?>" novalidate>
          <p class="meta">Form 5 | Researcher Dashboard | 4 inputs</p>
          <h2>Message participants</h2>

          <div class="field">
            <label for="study">Study</label>
            <select id="study" name="study" class="<?= invalid($errors, 'study') ?>" required>
              <?= options(STUDIES, $old['study'] ?? '') ?>
            </select>
            <?= err($errors, 'study') ?>
          </div>

          <div class="field">
            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject" value="<?= e($old['subject'] ?? '') ?>" class="<?= invalid($errors, 'subject') ?>" required>
            <?= err($errors, 'subject') ?>
          </div>

          <div class="field">
            <label for="message">Message</label>
            <textarea id="message" name="message" data-min="10" class="<?= invalid($errors, 'message') ?>" required><?= e($old['message'] ?? '') ?></textarea>
            <?= err($errors, 'message') ?>
          </div>

          <div class="field">
            <label for="sendDate">Send date</label>
            <input type="date" id="sendDate" name="sendDate" value="<?= e($old['sendDate'] ?? '') ?>" data-future class="<?= invalid($errors, 'sendDate') ?>" required>
            <?= err($errors, 'sendDate') ?>
          </div>

          <button type="submit">Submit</button>
        </form>
      </div>

      <!-- Right column -->
      <div class="side">

        <div class="card">
          <h2>Latest co-researchers</h2>
          <p class="note">Joined from <code>co_researchers</code> and <code>users</code>.</p>
          <?php if (!$latest): ?>
            <p class="empty">No co-researchers yet.</p>
          <?php else: ?>
            <ul class="list">
              <?php foreach ($latest as $person): ?>
                <li>
                  <span><?= e($person['name']) ?><br><small><?= e($person['study']) ?></small></span>
                  <small>added by <?= e($person['added_by'] ?? 'unknown') ?></small>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>

        <div class="card">
          <h2>Scheduled messages</h2>
          <?php if (!$messages): ?>
            <p class="empty">No messages yet. Submit the form to see one here.</p>
          <?php else: ?>
            <ul class="list">
              <?php foreach (array_reverse($messages) as $item): ?>
                <li><span><?= e($item['subject']) ?></span><small><?= e($item['study']) ?> | <?= e($item['date']) ?></small></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>

      </div>
    </div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
