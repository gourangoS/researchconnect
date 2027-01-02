
<?php
$search = trim($_GET['search'] ?? '');
$statusFilter = trim($_GET['status'] ?? 'All statuses');

$filteredApplications = array_filter(
    $applications,
    function ($application) use ($search, $statusFilter) {

        $matchesSearch = $search === '' ||
            stripos($application['title'], $search) !== false ||
            stripos($application['researcher'], $search) !== false;

        $matchesStatus = $statusFilter === 'All statuses' ||
            $application['status'] === $statusFilter;

        return $matchesSearch && $matchesStatus;
    }
);

$nameParts = explode(' ', trim($participant['name']));
$avatar = '';

foreach ($nameParts as $part) {
    $avatar .= strtoupper(substr($part, 0, 1));
}

$showWithdrawn = isset($_GET['withdrawn']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications - ResearchConnect</title>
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

        <span class="role-pill">Participant</span>

        <nav class="side-menu">
            <ul>
                <li>
                    <a href="index.php?page=participant-studies">
                        Available Studies
                    </a>
                </li>

                <li>
                    <a href="index.php?page=my-applications" class="active">
                        My Applications
                    </a>
                </li>

                <li>
                    <a href="index.php?page=participant-account-settings">
                        Account Settings
                    </a>
                </li>
            </ul>
        </nav>

        <div class="side-bottom">

            <p class="side-links">
                <a href="#">Help &amp; support</a>
                <a href="index.php?page=home">Back to website &nearr;</a>
            </p>

            <div class="user-box">

                <span class="avatar">
                    <?= htmlspecialchars($avatar) ?>
                </span>

                <div>
                    <strong>
                        <?= htmlspecialchars($participant['name']) ?>
                    </strong>

                    <span class="muted">Participant</span>
                </div>

            </div>

            <a href="Controllers/LogoutController.php">Log out</a>

        </div>

    </aside>


    <div class="content">

        <header class="page-top">

            <span class="muted">
                Participant workspace / My Applications
            </span>

            <span class="muted">
                <?= date('d F Y') ?>
            </span>

        </header>


        <main class="dash-main">

            <div class="welcome-row">

                <div>
                    <h1>My applications</h1>

                    <p class="muted">
                        Track your applications and see what comes next.
                    </p>
                </div>

                <div class="application-actions">

                    <a class="btn"
                       href="index.php?page=participant-studies">
                        Available Studies
                    </a>

                    <a class="btn"
                       href="index.php?page=my-applications">
                        My Applications
                    </a>

                    <a class="btn"
                       href="index.php?page=participant-account-settings">
                        Account Settings
                    </a>

                </div>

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

                <form
                    class="toolbar"
                    method="GET"
                    action="index.php"
                    id="applicationFilter">

                    <input type="hidden" name="page" value="my-applications">

                    <div class="search-box">

                        <span class="search-icon"></span>

                        <input
                            type="search"
                            name="search"
                            placeholder="Search your applications"
                            value="<?= htmlspecialchars($search) ?>">

                    </div>

                    <select name="status" id="statusFilter">

                        <option value="All statuses"
                            <?= $statusFilter === 'All statuses' ? 'selected' : '' ?>>
                            All statuses
                        </option>

                        <option value="Pending"
                            <?= $statusFilter === 'Pending' ? 'selected' : '' ?>>
                            Pending
                        </option>

                        <option value="Accepted"
                            <?= $statusFilter === 'Accepted' ? 'selected' : '' ?>>
                            Accepted
                        </option>

                        <option value="Rejected"
                            <?= $statusFilter === 'Rejected' ? 'selected' : '' ?>>
                            Rejected
                        </option>

                    </select>

                    <button type="submit" class="btn">Search</button>

                </form>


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

                            <?php if (count($filteredApplications) > 0): ?>

                                <?php foreach ($filteredApplications as $application): ?>

                                    <tr>

                                        <td>
                                            <strong>
                                                <?= htmlspecialchars($application['title']) ?>
                                            </strong>

                                            <br>

                                            <span class="muted small">
                                                <?= htmlspecialchars($application['researcher']) ?>
                                                · <?= htmlspecialchars($application['study_mode']) ?>
                                                · <?= htmlspecialchars($application['location']) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($application['applied']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($application['study_dates']) ?>
                                        </td>

                                        <td>
                                            <span class="badge <?= strtolower(htmlspecialchars($application['status'])) ?>">
                                                <?= htmlspecialchars($application['status']) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <span class="detail-note">
                                                <?= htmlspecialchars($application['note']) ?>
                                            </span>

                                            <a class="view-link"
                                               href="index.php?page=participant-studies">
                                                View study &rarr;
                                            </a>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="5">No applications found.</td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>


                <div class="panel-foot">
                    <span class="muted small">
                        Showing <?= count($filteredApplications) ?>
                        of <?= $total ?> applications
                    </span>
                </div>

            </section>


            <?php if ($showWithdrawn): ?>

                <div class="info-banner">

                    <span class="info-icon">i</span>

                    <div>
                        <strong>Application withdrawn successfully.</strong>

                        <p class="muted">
                            The withdrawn application is no longer shown in your application history.
                        </p>
                    </div>

                </div>

            <?php endif; ?>


            <?php if ($accepted > 0): ?>

                <div class="info-banner">

                    <span class="info-icon">i</span>

                    <div>
                        <strong>You have an accepted application.</strong>

                        <p class="muted">
                            Your researcher will send participation instructions.
                            Check your application for further updates.
                        </p>
                    </div>

                </div>

            <?php endif; ?>


            <section class="status-cards">

                <div class="status-card">
                    <h3>Pending</h3>
                    <p>The researcher is reviewing your application.</p>
                </div>

                <div class="status-card">
                    <h3>Accepted</h3>
                    <p>You have been selected. Watch for study instructions.</p>
                </div>

                <div class="status-card">
                    <h3>Rejected</h3>
                    <p>You were not selected this time. You can explore other studies.</p>
                </div>

            </section>


            <section class="withdraw-section" id="withdraw">

                <h2>Withdraw Application</h2>

                <p class="muted">
                    If you no longer want to participate in a study,
                    you can withdraw your pending application here.
                </p>


                <?php if ($error !== ''): ?>

                    <p class="form-error">
                        <?= htmlspecialchars($error) ?>
                    </p>

                <?php endif; ?>


                <?php if (count($pendingApplications) > 0): ?>

                    <form
                        class="withdraw-form"
                        id="withdrawForm"
                        method="POST"
                        action="index.php?page=my-applications#withdraw">


                        <div class="form-group">

                            <label for="study">
                                Select application
                            </label>

                            <select name="study" id="study">

                                <option value="">
                                    Choose a pending application
                                </option>

                                <?php foreach ($pendingApplications as $pendingApplication): ?>

                                    <option
                                        value="<?= (int)$pendingApplication['id'] ?>"
                                        <?= (($_POST['study'] ?? '') == $pendingApplication['id']) ? 'selected' : '' ?>>

                                        <?= htmlspecialchars($pendingApplication['title']) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                            <small class="error" id="studyError"></small>

                        </div>


                        <div class="form-group">

                            <label for="withdrawReason">
                                Reason for withdrawal
                            </label>

                            <select name="withdrawReason" id="withdrawReason">

                                <option value="">Select a reason</option>

                                <option value="Schedule Conflict"
                                    <?= ($_POST['withdrawReason'] ?? '') === 'Schedule Conflict' ? 'selected' : '' ?>>
                                    Schedule Conflict
                                </option>

                                <option value="Personal Reasons"
                                    <?= ($_POST['withdrawReason'] ?? '') === 'Personal Reasons' ? 'selected' : '' ?>>
                                    Personal Reasons
                                </option>

                                <option value="No Longer Interested"
                                    <?= ($_POST['withdrawReason'] ?? '') === 'No Longer Interested' ? 'selected' : '' ?>>
                                    No Longer Interested
                                </option>

                                <option value="Unable to Meet Requirements"
                                    <?= ($_POST['withdrawReason'] ?? '') === 'Unable to Meet Requirements' ? 'selected' : '' ?>>
                                    Unable to Meet Requirements
                                </option>

                                <option value="Other"
                                    <?= ($_POST['withdrawReason'] ?? '') === 'Other' ? 'selected' : '' ?>>
                                    Other
                                </option>

                            </select>

                            <small class="error" id="withdrawReasonError"></small>

                        </div>


                        <div class="form-group">

                            <label for="withdrawComments">
                                Additional comments
                            </label>

                            <textarea
                                name="withdrawComments"
                                id="withdrawComments"
                                rows="4"
                                placeholder="Write your comments here..."><?= htmlspecialchars($_POST['withdrawComments'] ?? '') ?></textarea>

                            <small class="error" id="withdrawCommentsError"></small>

                        </div>


                        <div class="form-group">

                            <label class="confirm-label">

                                <input
                                    type="checkbox"
                                    name="withdrawConfirm"
                                    id="withdrawConfirm"
                                    value="yes"
                                    <?= isset($_POST['withdrawConfirm']) ? 'checked' : '' ?>>

                                I confirm that I want to withdraw this application.

                            </label>

                            <small class="error" id="withdrawConfirmError"></small>

                        </div>


                        <button type="submit" class="btn">
                            Withdraw Application
                        </button>

                    </form>

                <?php else: ?>

                    <p class="muted">
                        You do not have any pending applications available to withdraw.
                    </p>

                <?php endif; ?>

            </section>


            <footer class="site-foot">

                <div class="foot-row">

                    <span>
                        &copy; 2026 ResearchConnect &middot;
                        American International University-Bangladesh (AIUB) &middot;
                        Md Sabbir Hossain &middot; ID: 24-58208-2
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

<script src="Views/script.js"></script>

</body>
</html>
