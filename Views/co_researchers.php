<?php include __DIR__ . '/includes/researcher_header.php'; ?>

    <?php if ($done !== '') { ?>
      <p class="success show flash"><?php echo h($done); ?></p>
    <?php } ?>

    <div class="layout">

      <!-- Left column: Form 3 and Form 4 -->
      <div class="forms">

        <!-- Form 3: add a co-researcher (CREATE) -->
        <form class="card validate-form" action="index.php?page=co-researchers" method="post" novalidate>
          <input type="hidden" name="action" value="add">
          <p class="meta">Form 3 | Co-researchers | 4 inputs</p>
          <h2>Add co-researcher</h2>

          <div class="field">
            <label for="addName">Name</label>
            <input type="text" id="addName" name="name" value="<?php echo h($add['name']); ?>" class="<?php echo invalidClass($addErrors, 'name'); ?>" required>
            <?php echo fieldError($addErrors, 'name'); ?>
          </div>

          <div class="field">
            <label for="addEmail">Email</label>
            <input type="email" id="addEmail" name="email" value="<?php echo h($add['email']); ?>" class="<?php echo invalidClass($addErrors, 'email'); ?>" required>
            <?php echo fieldError($addErrors, 'email'); ?>
          </div>

          <div class="field">
            <label for="addStudy">Study</label>
            <select id="addStudy" name="study_id" class="<?php echo invalidClass($addErrors, 'study_id'); ?>" required>
              <?php echo rowOptions($studies, 'id', 'title', $add['study_id']); ?>
            </select>
            <?php echo fieldError($addErrors, 'study_id'); ?>
          </div>

          <div class="field">
            <label for="addNote">Access note</label>
            <textarea id="addNote" name="note" class="<?php echo invalidClass($addErrors, 'note'); ?>" required><?php echo h($add['note']); ?></textarea>
            <?php echo fieldError($addErrors, 'note'); ?>
          </div>

          <button type="submit">Submit</button>
        </form>

        <!-- Form 4: change access (UPDATE) -->
        <form class="card validate-form" action="index.php?page=co-researchers" method="post" novalidate>
          <input type="hidden" name="action" value="update">
          <p class="meta">Form 4 | Co-researchers | 4 inputs</p>
          <h2>Change access</h2>

          <div class="field">
            <label for="changePerson">Co-researcher</label>
            <select id="changePerson" name="person_id" class="<?php echo invalidClass($updErrors, 'person_id'); ?>" required>
              <?php echo rowOptions($people, 'id', 'name', $upd['person_id']); ?>
            </select>
            <?php echo fieldError($updErrors, 'person_id'); ?>
          </div>

          <div class="field">
            <label for="changeStudy">Study</label>
            <select id="changeStudy" name="study_id" class="<?php echo invalidClass($updErrors, 'study_id'); ?>" required>
              <?php echo rowOptions($studies, 'id', 'title', $upd['study_id']); ?>
            </select>
            <?php echo fieldError($updErrors, 'study_id'); ?>
          </div>

          <div class="field">
            <label for="accessLevel">Access level</label>
            <select id="accessLevel" name="access" class="<?php echo invalidClass($updErrors, 'access'); ?>" required>
              <?php echo listOptions($accessLevels, $upd['access']); ?>
            </select>
            <?php echo fieldError($updErrors, 'access'); ?>
          </div>

          <div class="field">
            <label for="changeReason">Reason</label>
            <textarea id="changeReason" name="reason" class="<?php echo invalidClass($updErrors, 'reason'); ?>" required><?php echo h($upd['reason']); ?></textarea>
            <?php echo fieldError($updErrors, 'reason'); ?>
          </div>

          <button type="submit">Submit</button>
        </form>

      </div>

      <!-- Right column: the table (READ) with a Delete button on each row -->
      <div class="side">
        <div class="card">
          <h2>Current co-researchers <span class="badge"><?php echo count($people); ?></span></h2>

          <?php if (count($people) === 0) { ?>
            <p class="empty">No co-researchers yet. Add one with the form.</p>
          <?php } else { ?>
            <table>
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Study</th>
                  <th>Access</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($people as $person) { ?>
                  <tr>
                    <td><?php echo h($person['name']); ?><br><small><?php echo h($person['email']); ?></small></td>
                    <td><?php echo h($person['study_title']); ?></td>
                    <td><span class="badge"><?php echo h($person['access_level']); ?></span></td>
                    <td>
                      <form action="index.php?page=co-researchers" method="post" class="delete-form" data-confirm="Delete <?php echo h($person['name']); ?>?">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo (int)$person['id']; ?>">
                        <button type="submit" class="btn-danger">Delete</button>
                      </form>
                    </td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          <?php } ?>
        </div>
      </div>

    </div>

<?php include __DIR__ . '/includes/researcher_footer.php'; ?>
