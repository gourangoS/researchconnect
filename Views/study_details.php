<?php
include __DIR__ . '/includes/researcher_header.php';

// Show "-" for empty values and for the 0000-00-00 dates
function showValue($value) {
	if ($value === null || $value === '' || strpos((string)$value, '0000-00-00') === 0) {
		return '-';
	}
	return $value;
}
?>

    <?php if ($done !== '') { ?>
      <p class="success show flash"><?php echo h($done); ?></p>
    <?php } ?>

    <?php if (!$study) { ?>
      <div class="card">
        <h2>No studies yet</h2>
        <p class="empty">There is no study in the database. Create one first, then come back.</p>
      </div>
    <?php } else { ?>

    <!-- Choose which study to look at -->
    <nav>
      <?php foreach ($studies as $item) { ?>
        <a href="StudyDetailsController.php?study_id=<?php echo (int)$item['id']; ?>" class="<?php echo (int)$item['id'] === $studyId ? 'active' : ''; ?>"><?php echo h($item['title']); ?></a>
      <?php } ?>
    </nav>

    <div class="layout">

      <!-- Left column: Form 2 -->
      <div class="forms">
        <form class="card validate-form" action="StudyDetailsController.php?study_id=<?php echo $studyId; ?>" method="post" novalidate>
          <p class="meta">Form 2 | Study Details | 5 inputs</p>
          <h2>Apply to study</h2>

          <div class="field">
            <label for="full_name">Full name</label>
            <input type="text" id="full_name" name="full_name" value="<?php echo h($old['full_name']); ?>" class="<?php echo invalidClass($errors, 'full_name'); ?>" required>
            <?php echo fieldError($errors, 'full_name'); ?>
          </div>

          <div class="field">
            <label for="phone">Phone</label>
            <input type="tel" id="phone" name="phone" value="<?php echo h($old['phone']); ?>" class="<?php echo invalidClass($errors, 'phone'); ?>" required>
            <?php echo fieldError($errors, 'phone'); ?>
          </div>

          <div class="field">
            <label for="available_date">Available date</label>
            <input type="date" id="available_date" name="available_date" value="<?php echo h($old['available_date']); ?>" data-future class="<?php echo invalidClass($errors, 'available_date'); ?>" required>
            <?php echo fieldError($errors, 'available_date'); ?>
          </div>

          <div class="field">
            <label for="why">Why do you want to join?</label>
            <textarea id="why" name="why" data-min="10" class="<?php echo invalidClass($errors, 'why'); ?>" required><?php echo h($old['why']); ?></textarea>
            <?php echo fieldError($errors, 'why'); ?>
          </div>

          <div class="field">
            <div class="check">
              <input type="checkbox" id="consent" name="consent" value="1" <?php echo $old['consent'] !== '' ? 'checked' : ''; ?> required>
              <label for="consent">I give my consent</label>
            </div>
            <?php echo fieldError($errors, 'consent'); ?>
          </div>

          <button type="submit">Submit</button>
        </form>
      </div>

      <!-- Right column -->
      <div class="side">

        <div class="card">
          <h2><?php echo h($study['title']); ?></h2>
          <div class="row"><span>Category</span><strong><?php echo h(showValue($study['category'])); ?></strong></div>
          <div class="row"><span>Location</span><strong><?php echo h(showValue($study['location'])); ?></strong></div>
          <div class="row"><span>Mode</span><strong><?php echo h(showValue($study['mode'])); ?></strong></div>
          <div class="row"><span>Duration</span><strong><?php echo h(showValue($study['duration'])); ?></strong></div>
          <div class="row"><span>Compensation</span><strong><?php echo h(showValue($study['compensation'])); ?></strong></div>
          <div class="row"><span>Participants needed</span><strong><?php echo h(showValue($study['participants_needed'])); ?></strong></div>
          <div class="row"><span>Start date</span><strong><?php echo h(showValue($study['start_date'])); ?></strong></div>
          <div class="row"><span>End date</span><strong><?php echo h(showValue($study['end_date'])); ?></strong></div>
          <div class="row"><span>Lead researcher</span><strong><?php echo h(showValue($study['lead_researcher'])); ?></strong></div>
          <div class="row"><span>Status</span><strong><?php echo h(ucfirst($study['approval'])); ?></strong></div>
        </div>

        <div class="card">
          <h2>Research team <span class="badge"><?php echo count($team); ?></span></h2>
          <p class="note">From the <code>study_coresearchers</code> table.</p>
          <?php if (count($team) === 0) { ?>
            <p class="empty">No co-researchers on this study yet.</p>
          <?php } else { ?>
            <ul class="list">
              <?php foreach ($team as $person) { ?>
                <li><span><?php echo h($person['name']); ?></span><small><?php echo h($person['access_level']); ?></small></li>
              <?php } ?>
            </ul>
          <?php } ?>
        </div>

        <div class="card">
          <h2>Applications <span class="badge"><?php echo count($applications); ?></span></h2>
          <?php if (count($applications) === 0) { ?>
            <p class="empty">No applications yet. Submit the form to see one here.</p>
          <?php } else { ?>
            <ul class="list">
              <?php foreach ($applications as $item) { ?>
                <li><span><?php echo h($item['name']); ?></span><small>Available: <?php echo h($item['date']); ?></small></li>
              <?php } ?>
            </ul>
          <?php } ?>
        </div>

      </div>
    </div>

    <?php } ?>

<?php include __DIR__ . '/includes/researcher_footer.php'; ?>
