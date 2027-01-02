
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Study - ResearchConnect</title>
    <link rel="stylesheet" href="Views/style.css">
</head>

<body>
    <div class="layout">

        <aside class="sidebar pro">
            <div class="logo-row">
                <div class="logo-mark">RC</div>
                <span class="brand">ResearchConnect</span>
            </div>

            <p class="side-label">WORKSPACE</p>
            <span class="role-pill">Researcher</span>

            <nav class="side-menu">
                <ul>
                    <li><a href="index.php?page=researcher-dashboard">Dashboard</a></li>
                    <li><a href="index.php?page=create-study" class="active">Create Study</a></li>
                    <li><a href="index.php?page=study-documents">Study documents</a></li>
                    <li><a href="index.php?page=applicants">Applicants</a></li>
                    <li><a href="index.php?page=co-researchers">Co-researchers</a></li>
                </ul>
            </nav>

            <div class="side-bottom">
                <p class="side-links">
                    <a href="#">Help &amp; support</a>
                    <a href="index.php?page=home">Back to website &nearr;</a>
                </p>

                <div class="user-box">
                    <span class="avatar"><?= htmlspecialchars($initials) ?></span>
                    <div>
                        <strong><?= htmlspecialchars($researcher['name']) ?></strong>
                        <span class="muted">Researcher</span>
                    </div>
                </div>

                <a href="Controllers/LogoutController.php">Log out</a>
            </div>
        </aside>

        <div class="content">

            <header class="page-top">
                <span class="muted">Researcher workspace / Create Study</span>
            </header>

            <main class="dash-main study-main">

                <h1>Create a study</h1>

                <p class="muted intro">
                    Tell participants what your research is about and what taking part involves.
                    Once submitted, Admin will review the title and description before the study becomes visible.
                </p>

                <?php if (!empty($_GET['created'])): ?>
                    <div class="info-banner">
                        <span class="info-icon">i</span>
                        <div>
                            <strong>Study submitted for approval!</strong>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="info-banner">
                    <span class="info-icon">i</span>
                    <div>
                        <strong>Submit for approval</strong>
                        <p class="muted">
                            Admin will review the title and description before the study becomes visible to participants.
                        </p>
                    </div>
                </div>

                <form action="index.php?page=create-study" method="post"
                      class="study-layout" id="studyForm" novalidate>

                    <div class="form-col">

                        <section class="form-card">
                            <h2>Study essentials</h2>
                            <p class="muted">
                                Clear, specific details help participants find the right study.
                            </p>

                            <label for="title">Study title *</label>
                            <input id="title" name="title"
                                   placeholder="Campus Belonging &amp; Student Life"
                                   value="<?= htmlspecialchars($old['title'] ?? '') ?>">
                            <small class="error" id="titleError"><?= htmlspecialchars($errors['title'] ?? '') ?></small>

                            <label for="category">Research category *</label>
                            <select id="category" name="category">
                                <option value="">Select a category</option>
                                <?php foreach ($categories as $c): ?>
                                    <option value="<?= htmlspecialchars($c) ?>"
                                        <?= ($old['category'] ?? '') === $c ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($c) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="error" id="categoryError"><?= htmlspecialchars($errors['category'] ?? '') ?></small>

                            <label for="summary">Study summary *</label>
                            <textarea id="summary" name="summary" rows="4"
                                      placeholder="Help us understand how university students build a sense of belonging on campus. This study explores everyday social experiences and their connection to wellbeing."><?= htmlspecialchars($old['summary'] ?? '') ?></textarea>
                            <small class="error" id="summaryError"><?= htmlspecialchars($errors['summary'] ?? '') ?></small>
                        </section>

                        <section class="form-card">
                            <h2>Eligibility &amp; participation</h2>
                            <p class="muted">Tell participants who can join and what to expect.</p>

                            <label for="eligibility">Who can participate? *</label>
                            <textarea id="eligibility" name="eligibility" rows="3"
                                      placeholder="Current university students aged 18 or older. Participants must be able to complete a survey in English. No previous research experience is needed."><?= htmlspecialchars($old['eligibility'] ?? '') ?></textarea>
                            <small class="error" id="eligibilityError"><?= htmlspecialchars($errors['eligibility'] ?? '') ?></small>

                            <div class="form-row">
                                <div>
                                    <label for="time">Time commitment *</label>
                                    <input id="time" name="time" placeholder="25 minutes"
                                           value="<?= htmlspecialchars($old['time'] ?? '') ?>">
                                    <small class="error" id="timeError"><?= htmlspecialchars($errors['time'] ?? '') ?></small>
                                </div>

                                <div>
                                    <label for="participants">Participants needed *</label>
                                    <input type="number" id="participants" name="participants" min="1"
                                           value="<?= htmlspecialchars($old['participants'] ?? '') ?>">
                                    <small class="error" id="participantsError"><?= htmlspecialchars($errors['participants'] ?? '') ?></small>
                                </div>
                            </div>

                            <div class="form-row">
                                <div>
                                    <label for="compensation">Compensation</label>
                                    <input id="compensation" name="compensation"
                                           placeholder="৳300 bKash"
                                           value="<?= htmlspecialchars($old['compensation'] ?? '') ?>">
                                    <small class="error" id="compensationError"><?= htmlspecialchars($errors['compensation'] ?? '') ?></small>
                                </div>

                                <div>
                                    <label for="location">Location *</label>
                                    <input id="location" name="location"
                                           placeholder="AIUB Research Lab"
                                           value="<?= htmlspecialchars($old['location'] ?? '') ?>">
                                    <small class="error" id="locationError"><?= htmlspecialchars($errors['location'] ?? '') ?></small>
                                </div>
                            </div>
                        </section>

                        <section class="form-card">
                            <h2>Schedule &amp; researcher information</h2>
                            <p class="muted">Set the study dates and contact details.</p>

                            <div class="form-row">
                                <div>
                                    <label for="startDate">Study start date *</label>
                                    <input type="date" id="startDate" name="start"
                                           value="<?= htmlspecialchars($old['start'] ?? '') ?>">
                                    <small class="error" id="startDateError"><?= htmlspecialchars($errors['startDate'] ?? '') ?></small>
                                </div>

                                <div>
                                    <label for="endDate">Study end date *</label>
                                    <input type="date" id="endDate" name="end"
                                           value="<?= htmlspecialchars($old['end'] ?? '') ?>">
                                    <small class="error" id="endDateError"><?= htmlspecialchars($errors['endDate'] ?? '') ?></small>
                                </div>
                            </div>

                            <div class="form-row">
                                <div>
                                    <label for="lead">Lead researcher</label>
                                    <input id="lead" name="lead"
                                           value="<?= htmlspecialchars($old['lead'] ?? $researcher['name']) ?>">
                                    <small class="error" id="leadError"><?= htmlspecialchars($errors['lead'] ?? '') ?></small>
                                </div>

                                <div>
                                    <label for="contactEmail">Contact email *</label>
                                    <input type="email" id="contactEmail" name="contact"
                                           value="<?= htmlspecialchars($old['contact'] ?? $researcher['email']) ?>">
                                    <small class="error" id="contactEmailError"><?= htmlspecialchars($errors['contactEmail'] ?? '') ?></small>
                                </div>
                            </div>
                        </section>

                        <label class="confirm-row">
                            <input type="checkbox" id="ethics" name="ethics"
                                <?= !empty($old['ethics']) ? 'checked' : '' ?>>
                            I confirm that these details are accurate and this study meets my institution's research ethics requirements.
                        </label>

                        <small class="error" id="ethicsError"><?= htmlspecialchars($errors['ethics'] ?? '') ?></small>
                        <small class="error"><?= htmlspecialchars($errors['form'] ?? '') ?></small>

                        <div class="submit-bar">
                            <a class="btn" href="index.php?page=researcher-dashboard">Cancel</a>
                            <button class="primary" type="submit">Submit for approval</button>
                        </div>

                        <section class="form-card" id="submittedSection">
                            <h2>My submitted studies</h2>

                            <p class="muted" id="emptyMsg"
                                <?= !empty($studies) ? 'style="display:none"' : '' ?>>
                                No studies submitted yet.
                            </p>

                            <div id="studyList">
                                <?php foreach ($studies as $s): ?>
                                    <div class="study-item">

                                        <h3><?= htmlspecialchars($s['title']) ?></h3>

                                        <p>
                                            <?= htmlspecialchars($s['category']) ?>
                                            · <?= htmlspecialchars($s['duration']) ?>
                                            · <?= htmlspecialchars($s['location']) ?>
                                        </p>

                                        <span class="badge">
                                            <?= $s['approval'] === 'approved' ? 'Approved' : 'Pending approval' ?>
                                        </span>

                                        <button type="submit"
                                                form="deleteForm"
                                                name="deleteId"
                                                value="<?= (int)$s['id'] ?>"
                                                class="delete-btn">
                                            Delete
                                        </button>

                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </section>

                    </div>

                    <aside class="side-col">

                        <div class="form-card">
                            <h3>Before you submit</h3>
                            <ul class="check-items">
                                <li>Use a descriptive title</li>
                                <li>Explain the time commitment</li>
                                <li>List eligibility clearly</li>
                                <li>Include contact details</li>
                            </ul>
                        </div>

                        <div class="form-card">
                            <h3>Study owner</h3>
                            <p><strong><?= htmlspecialchars($researcher['name']) ?></strong></p>
                            <p class="muted">
                                <?= htmlspecialchars($researcher['university'] ?? '') ?><br>
                                <?= htmlspecialchars($researcher['department'] ?? '') ?>
                            </p>
                            <p class="muted">
                                You can add co-researchers after publishing.
                                Application decisions remain with you.
                            </p>
                        </div>

                        <div class="note admin-note">
                            <strong>Admin approval</strong>
                            <p class="muted">
                                A new study requires Admin to check the title and description are valid,
                                not spam or fake. Your document uploads publish directly;
                                this submission is for study visibility only.
                            </p>
                        </div>

                    </aside>

                </form>

                <form id="deleteForm" action="index.php?page=create-study" method="post"></form>

                <footer>
                    &copy; 2026 ResearchConnect &middot;
                    American International University-Bangladesh (AIUB) &middot;
                    Md Sabbir Hossain &middot; ID: 24-58208-2 &middot;
                    <a href="#">Privacy</a> &middot;
                    <a href="#">Terms</a> &middot;
                    <a href="#">Support</a>
                </footer>

            </main>
        </div>

    </div>

    <!-- Delete confirmation popup -->
    <div id="confirmToast" class="toast confirm-toast">
        <div class="toast-message">
            <strong>Delete this study?</strong>
            <p>Are you sure you want to delete this study? This action cannot be undone.</p>
        </div>

        <div class="toast-actions">
            <button type="button" id="cancelDeleteBtn">Cancel</button>
            <button type="button" id="confirmDeleteBtn">Delete study</button>
        </div>
    </div>

    <div id="toast" class="toast"></div>

    <script src="Views/script.js"></script>
</body>

</html>
