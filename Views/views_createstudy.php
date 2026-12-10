<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Study - ResearchConnect</title>
    <link rel="stylesheet" href="assets/style.css">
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
                    <span class="avatar">FR</span>
                    <div>
                        <strong>Dr. Farhana Rahman</strong>
                        <span class="muted">Researcher</span>
                    </div>
                </div>

                <a href="index.php?page=login">Log out</a>
            </div>
        </aside>

        <div class="content">

            <header class="page-top">
                <span class="muted">Researcher workspace / Create Study</span>
                <span class="muted">16 October 2026</span>
            </header>

            <main class="dash-main study-main">

                <h1>Create a study</h1>
                <p class="muted intro">Tell participants what your research is about and what taking part involves. Once submitted, Admin will review the title and description before the study becomes visible.</p>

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
                        <p class="muted">Admin will review the title and description before the study becomes visible to participants.</p>
                    </div>
                </div>

                <form action="index.php?page=create-study" method="post" class="study-layout" id="studyForm" novalidate>

                    <div class="form-col">

                        <section class="form-card">
                            <h2>Study essentials</h2>
                            <p class="muted">Clear, specific details help participants find the right study.</p>

                            <label for="title">Study title *</label>
                            <input id="title" name="title" placeholder="Campus Belonging &amp; Student Life">
                            <small class="error" id="titleError"></small>

                            <label for="category">Research category *</label>
                            <select id="category" name="category">
                                <option value="">Select a category</option>
                                <option value="Social Sciences">Social Sciences</option>
                                <option value="Psychology">Psychology</option>
                                <option value="Education">Education</option>
                                <option value="Neuroscience">Neuroscience</option>
                                <option value="Health">Health</option>
                                <option value="Technology">Technology</option>
                            </select>
                            <small class="error" id="categoryError"></small>

                            <label for="summary">Study summary *</label>
                            <textarea id="summary" name="summary" rows="4" placeholder="Help us understand how university students build a sense of belonging on campus. This study explores everyday social experiences and their connection to wellbeing."></textarea>
                            <small class="error" id="summaryError"></small>
                        </section>

                        <section class="form-card">
                            <h2>Eligibility &amp; participation</h2>
                            <p class="muted">Tell participants who can join and what to expect.</p>

                            <label for="eligibility">Who can participate? *</label>
                            <textarea id="eligibility" name="eligibility" rows="3" placeholder="Current university students aged 18 or older. Participants must be able to complete a survey in English. No previous research experience is needed."></textarea>
                            <small class="error" id="eligibilityError"></small>

                            <div class="form-row">
                                <div>
                                    <label for="time">Time commitment *</label>
                                    <input id="time" name="time" placeholder="25 minutes">
                                    <small class="error" id="timeError"></small>
                                </div>

                                <div>
                                    <label for="participants">Participants needed *</label>
                                    <input type="number" id="participants" name="participants" min="1">
                                    <small class="error" id="participantsError"></small>
                                </div>
                            </div>

                            <div class="form-row">
                                <div>
                                    <label for="compensation">Compensation</label>
                                    <input id="compensation" name="compensation" placeholder="৳300 bKash">
                                </div>

                                <div>
                                    <label for="location">Location *</label>
                                    <input id="location" name="location" placeholder="AIUB Research Lab">
                                    <small class="error" id="locationError"></small>
                                </div>
                            </div>
                        </section>

                        <section class="form-card">
                            <h2>Schedule &amp; researcher information</h2>
                            <p class="muted">Set the study dates and contact details.</p>

                            <div class="form-row">
                                <div>
                                    <label for="startDate">Study start date *</label>
                                    <input type="date" id="startDate" name="start">
                                    <small class="error" id="startDateError"></small>
                                </div>

                                <div>
                                    <label for="endDate">Study end date *</label>
                                    <input type="date" id="endDate" name="end">
                                    <small class="error" id="endDateError"></small>
                                </div>
                            </div>

                            <div class="form-row">
                                <div>
                                    <label for="lead">Lead researcher</label>
                                    <input id="lead" name="lead" value="Dr. Farhana Rahman">
                                </div>

                                <div>
                                    <label for="contactEmail">Contact email *</label>
                                    <input type="email" id="contactEmail" name="contact" value="farhana.rahman@aiub.edu">
                                    <small class="error" id="contactEmailError"></small>
                                </div>
                            </div>
                        </section>

                        <label class="confirm-row">
                            <input type="checkbox" id="ethics" name="ethics">
                            I confirm that these details are accurate and this study meets my institution's research ethics requirements.
                        </label>
                        <small class="error" id="ethicsError"></small>

                        <div class="submit-bar">
                            <a class="btn" href="index.php?page=researcher-dashboard">Cancel</a>
                            <button class="primary" type="submit">Submit for approval</button>
                        </div>

                        <section class="form-card" id="submittedSection">
                            <h2>My submitted studies</h2>
                            <p class="muted" id="emptyMsg" <?= !empty($studies) ? 'style="display:none"' : '' ?>>No studies submitted yet.</p>
                            <div id="studyList">
                                <?php foreach ($studies as $s): ?>
                                    <div class="study-item">
                                        <h3><?= htmlspecialchars($s['title']) ?></h3>
                                        <p><?= htmlspecialchars($s['category']) ?> · <?= htmlspecialchars($s['time']) ?> · <?= htmlspecialchars($s['location']) ?></p>
                                        <span class="badge">Pending approval</span>
                                        <button type="button" class="delete-btn">Delete</button>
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
                            <p><strong>Dr. Farhana Rahman</strong></p>
                            <p class="muted">American International University-Bangladesh (AIUB)<br>Department of Psychology</p>
                            <p class="muted">You can add co-researchers after publishing. Application decisions remain with you.</p>
                        </div>

                        <div class="note admin-note">
                            <strong>Admin approval</strong>
                            <p class="muted">A new study requires Admin to check the title and description are valid, not spam or fake. Your document uploads publish directly; this submission is for study visibility only.</p>
                        </div>

                    </aside>

                </form>

                <footer>
                    &copy; 2026 ResearchConnect &middot;
                    American International University-Bangladesh (AIUB) &middot;
                    <a href="#">Privacy</a> &middot;
                    <a href="#">Terms</a> &middot;
                    <a href="#">Support</a>
                </footer>

            </main>
        </div>

    </div>

    <div id="toast" class="toast"></div>
    <script src="assets/script.js"></script>
</body>

</html>