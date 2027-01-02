<?php include __DIR__ . '/includes/researcher_header.php'; ?>

    <?php if ($done !== '') { ?>
      <p class="success show flash"><?php echo h($done); ?></p>
    <?php } ?>

    <!-- Number cards (all numbers come from the database) -->
    <div class="stats">
      <div class="card"><p class="stat-number"><?php echo $approvedStudies; ?></p><p class="stat-label">Approved studies</p></div>
      <div class="card"><p class="stat-number"><?php echo $pendingStudies; ?></p><p class="stat-label">Pending studies</p></div>
      <div class="card"><p class="stat-number"><?php echo $totalApplications; ?></p><p class="stat-label">Applications</p></div>
      <div class="card"><p class="stat-number"><?php echo $totalCoResearchers; ?></p><p class="stat-label">Co-researchers</p></div>
    </div>

    <div class="layout">

      <!-- Left column: Form 5 -->
      <div class="forms">
        <form class="card validate-form" action="index.php?page=researcher-dashboard" method="post" novalidate>
          <p class="meta">Form 5 | Researcher Dashboard | 4 inputs</p>
          <h2>Message participants</h2>

          <div class="field">
            <label for="study_id">Study</label>
            <select id="study_id" name="study_id" class="<?php echo invalidClass($errors, 'study_id'); ?>" required>
              <?php echo rowOptions($studies, 'id', 'title', $old['study_id']); ?>
            </select>
            <?php echo fieldError($errors, 'study_id'); ?>
          </div>

          <div class="field">
            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject" value="<?php echo h($old['subject']); ?>" class="<?php echo invalidClass($errors, 'subject'); ?>" required>
            <?php echo fieldError($errors, 'subject'); ?>
          </div>

          <div class="field">
            <label for="message">Message</label>
            <textarea id="message" name="message" data-min="10" class="<?php echo invalidClass($errors, 'message'); ?>" required><?php echo h($old['message']); ?></textarea>
            <?php echo fieldError($errors, 'message'); ?>
          </div>

          <div class="field">
            <label for="send_date">Send date</label>
            <input type="date" id="send_date" name="send_date" value="<?php echo h($old['send_date']); ?>" data-future class="<?php echo invalidClass($errors, 'send_date'); ?>" required>
            <?php echo fieldError($errors, 'send_date'); ?>
          </div>

          <button type="submit">Submit</button>
        </form>
      </div>

      <!-- Right column -->
      <div class="side">

        <div class="card">
          <h2>Latest co-researchers</h2>
          <p class="note">From <code>study_coresearchers</code> joined with <code>studies</code>.</p>
          <?php if (count($latestPeople) === 0) { ?>
            <p class="empty">No co-researchers yet.</p>
          <?php } else { ?>
            <ul class="list">
              <?php foreach ($latestPeople as $person) { ?>
                <li>
                  <span><?php echo h($person['name']); ?><br><small><?php echo h($person['study_title']); ?></small></span>
                  <small><?php echo h($person['access_level']); ?></small>
                </li>
              <?php } ?>
            </ul>
          <?php } ?>
        </div>

        <div class="card">
          <h2>Scheduled messages</h2>
          <?php if (count($messages) === 0) { ?>
            <p class="empty">No messages yet. Submit the form to see one here.</p>
          <?php } else { ?>
            <ul class="list">
              <?php foreach ($messages as $item) { ?>
                <li>
                  <span><?php echo h($item['subject']); ?></span>
                  <small><?php echo h($item['study_title']); ?> | <?php echo h($item['send_date']); ?></small>
                </li>
              <?php } ?>
            </ul>
          <?php } ?>
        </div>

      </div>
    </div>

<?php include __DIR__ . '/includes/researcher_footer.php'; ?>
