<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications - ResearchConnect</title>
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
            <span class="role-pill">Participant</span>

            <nav class="side-menu">
                <ul>
                    <li>
                        <a href="index.php?page=participant-studies">Available Studies</a>
                    </li>

                    <li>
                        <a href="index.php?page=my-applications" class="active">
                            My Applications
                        </a>
                    </li>

                     <li>
                    <a href="index.php?page=participant-account-settings" class="active">
                        Account Settings
                    </a></li>
                </ul>
            </nav>

            <div class="side-bottom">

                <p class="side-links">
                    <a href="#">Help &amp; support</a>
                    <a href="index.php?page=home">Back to website &nearr;</a>
                </p>

                <div class="user-box">
                    <span class="avatar">NJ</span>
                    <div>
                        <strong>Sabbir Hossain</strong>
                        <span class="muted">Participant</span>
                    </div>
                </div>

                <a href="index.php?page=login">Log out</a>

            </div>

        </aside>

        <div class="content">

            <header class="page-top">
                <span class="muted">Participant workspace / My Applications</span>
                <span class="muted">16 October 2026</span>
            </header>

            <main class="dash-main">

                <div class="welcome-row">
                    <div>
                        <h1>My applications</h1>
                        <p class="muted">
                            Track your applications and see what comes next.
                        </p>
                    </div>

                    <a class="btn" href="index.php?page=participant-studies">
                        Find more studies
                    </a>
                </div>

                <section class="grid">

                    <div class="stat">
                        <span class="muted">Total applications</span>
                        <strong><?= $total ?></strong>
                        <span class="muted">Your research journey so far</span>
                    </div>

                    <div class="stat">
                        <span class="muted">Pending</span>
                        <strong><?= $pending ?></strong>
                        <span class="muted">Waiting for a researcher</span>
                    </div>

                    <div class="stat">
                        <span class="muted">Accepted</span>
                        <strong><?= $accepted ?></strong>
                        <span class="muted">You have a place</span>
                    </div>

                    <div class="stat">
                        <span class="muted">Rejected</span>
                        <strong><?= $rejected ?></strong>
                        <span class="muted">Other opportunities await</span>
                    </div>

                </section>

                <section class="card panel">

                    <h2>Application history</h2>

                    <form class="toolbar" id="appFilters" novalidate>

                        <div class="search-box">
                            <span class="search-icon"></span>
                            <input type="search"
                                id="appSearch"
                                placeholder="Search your applications">
                        </div>

                        <select name="status" id="appStatus">
                            <option>All statuses</option>
                            <option>Pending</option>
                            <option>Accepted</option>
                            <option>Rejected</option>
                        </select>

                    </form>
                    <small class="error" id="appSearchError"></small>

                    <div class="table-box">

                        <table class="studies">

                            <thead>
                                <tr>
                                    <th>Study</th>
                                    <th>Applied</th>
                                    <th>Study dates</th>
                                    <th>Status</th>
                                    <th>Details</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($applications as $a): ?>
                                    <tr>
                                        <td>
                                            <strong><?= htmlspecialchars($a['title']) ?></strong><br>
                                            <span class="muted small">
                                                <?= htmlspecialchars($a['researcher']) ?> · In person · <?= htmlspecialchars($a['location']) ?>
                                            </span>
                                        </td>

                                        <td><?= htmlspecialchars($a['applied']) ?></td>
                                        <td><?= htmlspecialchars($a['dates']) ?></td>

                                        <td>
                                            <span class="badge <?= strtolower(htmlspecialchars($a['status'])) ?>"><?= htmlspecialchars($a['status']) ?></span>
                                        </td>

                                        <td>
                                            <span class="detail-note">
                                                <?= htmlspecialchars($a['note']) ?>
                                            </span>
                                            <a class="view-link" href="index.php?page=study-details">
                                                View study &rarr;
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                            </tbody>

                        </table>

                        <p id="noResult" style="display:none">No applications found.</p>

                    </div>

                    <div class="panel-foot">
                        <span class="muted small" id="appCount">
                            Showing all <?= $total ?> applications
                        </span>
                    </div>

                </section>

                <div class="info-banner">

                    <span class="info-icon">i</span>

                    <div>
                        <strong>
                            You are accepted for Digital Learning Habits
                        </strong>

                        <p class="muted">
                            Your researcher will send participation instructions
                            before 9 November. Look out for an email at
                            sabbirhossain@gmail.com.
                        </p>
                    </div>

                </div>

                <section class="status-cards">

                    <div class="status-card">
                        <h3>Pending</h3>
                        <p>
                            The researcher is reviewing your application.
                        </p>
                    </div>

                    <div class="status-card">
                        <h3>Accepted</h3>
                        <p>
                            You have been selected. Watch for study instructions.
                        </p>
                    </div>

                    <div class="status-card">
                        <h3>Rejected</h3>
                        <p>
                            You were not selected this time. You can explore other studies.
                        </p>
                    </div>

                </section>

                <!-- Withdraw Application Form -->

                <section class="card panel withdraw-section" id="withdraw">

                    <h2>Withdraw Application</h2>

                    <p class="muted">
                        If you no longer wish to participate in a study,
                        you can submit a withdrawal request below.
                    </p>

                    <form class="withdraw-form" id="withdrawForm" action="index.php?page=my-applications#withdraw" method="post" novalidate>

                        <div class="form-group">
                            <label for="studySearch">Select Your Application</label>

                            <input
                                type="search"
                                id="studySearch"
                                name="studySearch"
                                list="studyOptions"
                                placeholder="Search or select a study"
                               >
                            <small class="error" id="studySearchError"></small>

                            <datalist id="studyOptions">
                                <?php foreach ($applications as $a): ?>
                                    <option value="<?= htmlspecialchars($a['title']) ?>">
                                <?php endforeach; ?>
                            </datalist>
                        </div>

                        <div class="form-group">
                            <label for="withdrawReason">
                                Reason for Withdrawal
                            </label>

                            <select id="withdrawReason"
                                name="withdrawReason" >

                                <option value="">Select a reason</option>
                                <option value="Schedule Conflict">
                                    Schedule Conflict
                                </option>
                                <option value="Personal Reasons">
                                    Personal Reasons
                                </option>
                                <option value="No Longer Interested">
                                    No Longer Interested
                                </option>
                                <option value="Unable to Meet Requirements">
                                    Unable to Meet Requirements
                                </option>
                                <option value="Other">
                                    Other
                                </option>

                            </select>
                            <small class="error" id="withdrawReasonError"></small>
                        </div>

                        <div class="form-group">
                            <label for="withdrawComments">
                                Additional Comments
                            </label>

                            <textarea
                                id="withdrawComments"
                                name="withdrawComments"
                                rows="4"
                                placeholder="Write your comments here (optional)"></textarea>
                            <small class="error" id="withdrawCommentsError"></small>
                        </div>

                        <div class="form-group">

                            <label class="confirm-label">
                                <input
                                    type="checkbox"
                                    id="withdrawConfirm"
                                    name="withdrawConfirm"
                                    >

                                I confirm that I want to withdraw this application.
                            </label>
                            <small class="error" id="withdrawConfirmError"></small>

                        </div>

                        <button type="submit" class="btn">
                            Withdraw Application
                        </button>

                    </form>

                </section>

                <footer class="site-foot">

                    <div class="foot-row">

                        <span>
                            &copy; 2026 ResearchConnect &middot;
                            American International University-Bangladesh (AIUB)
                        </span>

                        <span>
                            <a href="#">Privacy</a> &middot;
                            <a href="#">Terms</a> &middot;
                            <a href="#">Support</a>
                        </span>

                    </div>

                </footer>

            </main>

        </div>

    </div>

    <div class="toast" id="toast"></div>

    <script src="assets/script.js"></script>

</body>
</html>