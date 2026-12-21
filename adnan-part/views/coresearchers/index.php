<?php
require __DIR__ . '/../partials/header.php';

// Keep typed values only for the form that failed
$add = ($failedForm === 'add')    ? $old : [];
$upd = ($failedForm === 'update') ? $old : [];
$addErrors = ($failedForm === 'add')    ? $errors : [];
$updErrors = ($failedForm === 'update') ? $errors : [];
?>

    <div class="layout">

      <!-- Left column: Form 3 and Form 4 -->
      <div class="forms">

        <!-- Form 3: Add co-researcher (CREATE) -->
        <form class="card validate-form" method="post" action="<?= url('co-researchers') ?>" novalidate>
          <input type="hidden" name="action" value="add">
          <p class="meta">Form 3 | Co-researchers | 4 inputs</p>
          <h2>Add co-researcher</h2>

          <div class="field">
            <label for="addName">Name</label>
            <input type="text" id="addName" name="name" value="<?= e($add['name'] ?? '') ?>" class="<?= invalid($addErrors, 'name') ?>" required>
            <?= err($addErrors, 'name') ?>
          </div>

          <div class="field">
            <label for="addEmail">Email</label>
            <input type="email" id="addEmail" name="email" value="<?= e($add['email'] ?? '') ?>" class="<?= invalid($addErrors, 'email') ?>" required>
            <?= err($addErrors, 'email') ?>
          </div>

          <div class="field">
            <label for="addStudy">Study</label>
            <select id="addStudy" name="study" class="<?= invalid($addErrors, 'study') ?>" required>
              <?= options(STUDIES, $add['study'] ?? '') ?>
            </select>
            <?= err($addErrors, 'study') ?>
          </div>

          <div class="field">
            <label for="addNote">Access note</label>
            <textarea id="addNote" name="note" class="<?= invalid($addErrors, 'note') ?>" required><?= e($add['note'] ?? '') ?></textarea>
            <?= err($addErrors, 'note') ?>
          </div>

          <button type="submit">Submit</button>
        </form>

        <!-- Form 4: Change access (UPDATE) -->
        <form class="card validate-form" method="post" action="<?= url('co-researchers') ?>" novalidate>
          <input type="hidden" name="action" value="update">
          <p class="meta">Form 4 | Co-researchers | 4 inputs</p>
          <h2>Change access</h2>

          <div class="field">
            <label for="changePerson">Co-researcher</label>
            <select id="changePerson" name="person" class="<?= invalid($updErrors, 'person') ?>" required>
              <?= optionsById(array_reverse($people), $upd['person'] ?? '') ?>
            </select>
            <?= err($updErrors, 'person') ?>
          </div>

          <div class="field">
            <label for="changeStudy">Study</label>
            <select id="changeStudy" name="study" class="<?= invalid($updErrors, 'study2') ?>" required>
              <?= options(STUDIES, $upd['study'] ?? '') ?>
            </select>
            <?= err($updErrors, 'study2') ?>
          </div>

          <div class="field">
            <label for="accessLevel">Access level</label>
            <select id="accessLevel" name="access" class="<?= invalid($updErrors, 'access') ?>" required>
              <?= options(ACCESS_LEVELS, $upd['access'] ?? '') ?>
            </select>
            <?= err($updErrors, 'access') ?>
          </div>

          <div class="field">
            <label for="changeReason">Reason</label>
            <textarea id="changeReason" name="reason" class="<?= invalid($updErrors, 'reason') ?>" required><?= e($upd['reason'] ?? '') ?></textarea>
            <?= err($updErrors, 'reason') ?>
          </div>

          <button type="submit">Submit</button>
        </form>

      </div>

      <!-- Right column: table (READ) with Delete button -->
      <div class="side">
        <div class="card">
          <h2>Current co-researchers <span class="badge"><?= count($people) ?></span></h2>

          <?php if (!$people): ?>
            <p class="empty">No co-researchers yet.</p>
          <?php else: ?>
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
                <?php foreach ($people as $person): ?>
                  <tr>
                    <td><?= e($person['name']) ?><br><small><?= e($person['email']) ?></small></td>
                    <td><?= e($person['study']) ?></td>
                    <td><span class="badge"><?= e($person['access_level']) ?></span></td>
                    <td>
                      <form method="post" action="<?= url('co-researchers') ?>" class="delete-form" data-confirm="Delete <?= e($person['name']) ?>?">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= e($person['id']) ?>">
                        <button type="submit" class="btn-danger">Delete</button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          <?php endif; ?>
        </div>
      </div>

    </div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
