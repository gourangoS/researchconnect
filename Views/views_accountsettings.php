
<?php
$accountEmail = $account['email'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings - ResearchConnect</title>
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
                    <a href="index.php?page=participant-studies">Available Studies</a>
                </li>

                <li>
                    <a href="index.php?page=my-applications">My Applications</a>
                </li>

                <li>
                    <a href="index.php?page=participant-account-settings" class="active">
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
                <span class="avatar"><?= htmlspecialchars($initials) ?></span>

                <div>
                    <strong><?= htmlspecialchars($account['name']) ?></strong>
                    <span class="muted">Participant</span>
                </div>
            </div>

            <a href="index.php?page=home">Log out</a>

        </div>

    </aside>

    <div class="content">

        <header class="page-top">
            <span class="muted">
                Participant workspace / Account Settings
            </span>

            <span class="muted">
                <?= date('d F Y') ?>
            </span>
        </header>

        <main class="dash-main">

            <div class="welcome-row">
                <div>
                    <h1>Account Settings</h1>
                    <p class="muted">
                        Manage your personal information and account security.
                    </p>
                </div>
            </div>

            <?php if ($success !== ''): ?>
                <div class="info-banner">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <?php if (isset($errors['form'])): ?>
                <p class="error"><?= htmlspecialchars($errors['form']) ?></p>
            <?php endif; ?>

            <section class="card panel">

                <h2>Current account</h2>

                <p>
                    <strong>Name:</strong>
                    <span id="currentName">
                        <?= htmlspecialchars($account['name']) ?>
                    </span>
                </p>

                <p>
                    <strong>Email:</strong>
                    <span id="currentEmail">
                        <?= htmlspecialchars($accountEmail) ?>
                    </span>
                </p>

            </section>

            <section class="card panel settings-card">

                <h2>Personal Information</h2>

                <p class="muted">
                    Leave any field blank if you do not want to update it.
                </p>

                <form
                    class="settings-form"
                    id="settingsForm"
                    action="index.php?page=participant-account-settings"
                    method="post">

                    <div class="form-group">

                        <label for="name">New Name</label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Enter your new name"
                            value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">

                        <small class="error" id="nameError">
                            <?= htmlspecialchars($errors['name'] ?? '') ?>
                        </small>

                    </div>

                    <div class="form-group">

                        <label for="email">New Email Address</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your new email"
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

                        <small class="error" id="emailError">
                            <?= htmlspecialchars($errors['email'] ?? '') ?>
                        </small>

                    </div>

                    <h2 class="section-heading">Change Password</h2>

                    <p class="form-note">
                        Only fill these fields if you want to change your password.
                    </p>

                    <div class="form-group">

                        <label for="currentPassword">Current Password</label>

                        <input
                            type="password"
                            id="currentPassword"
                            name="currentPassword"
                            placeholder="Enter current password">

                        <small class="error" id="currentPasswordError">
                            <?= htmlspecialchars($errors['currentPassword'] ?? '') ?>
                        </small>

                    </div>

                    <div class="form-group">

                        <label for="newPassword">New Password</label>

                        <input
                            type="password"
                            id="newPassword"
                            name="newPassword"
                            placeholder="Enter new password">

                        <small class="error" id="newPasswordError">
                            <?= htmlspecialchars($errors['newPassword'] ?? '') ?>
                        </small>

                    </div>

                    <div class="form-group">

                        <label for="confirmPassword">Confirm New Password</label>

                        <input
                            type="password"
                            id="confirmPassword"
                            name="confirmPassword"
                            placeholder="Confirm new password">

                        <small class="error" id="confirmPasswordError">
                            <?= htmlspecialchars($errors['confirmPassword'] ?? '') ?>
                        </small>

                    </div>

                    <button type="submit" class="btn">
                        Save Changes
                    </button>

                </form>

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

<script>
document.getElementById('settingsForm').addEventListener('submit', function (event) {

    let valid = true;

    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const currentPassword = document.getElementById('currentPassword').value;
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;

    const fields = [
        'name',
        'email',
        'currentPassword',
        'newPassword',
        'confirmPassword'
    ];

    fields.forEach(function (field) {
        document.getElementById(field + 'Error').textContent = '';
    });

    if (name !== '' && (name.length < 3 || !/^[\p{L} .'-]+$/u.test(name))) {
        document.getElementById('nameError').textContent =
            'Enter a valid name with at least 3 characters.';
        valid = false;
    }

    if (email !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        document.getElementById('emailError').textContent =
            'Please enter a valid email address.';
        valid = false;
    }

    const passwordRequested =
        currentPassword !== '' ||
        newPassword !== '' ||
        confirmPassword !== '';

    if (passwordRequested) {

        if (newPassword.length < 8) {
            document.getElementById('newPasswordError').textContent =
                'Password must be at least 8 characters.';
            valid = false;
        }

        if (confirmPassword === '') {
            document.getElementById('confirmPasswordError').textContent =
                'Please confirm your new password.';
            valid = false;
        } else if (newPassword !== confirmPassword) {
            document.getElementById('confirmPasswordError').textContent =
                'Passwords do not match.';
            valid = false;
        }
    }

    if (
        name === '' &&
        email === '' &&
        !passwordRequested
    ) {
        alert('Please enter something to update.');
<?php
$accountEmail = $account['email'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Account Settings - ResearchConnect</title>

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
                    <a href="index.php?page=my-applications">
                        My Applications
                    </a>
                </li>

                <li>
                    <a href="index.php?page=participant-account-settings" class="active">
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
                    <?= htmlspecialchars($initials) ?>
                </span>

                <div>
                    <strong>
                        <?= htmlspecialchars($account['name']) ?>
                    </strong>

                    <span class="muted">Participant</span>
                </div>

            </div>

            <a href="index.php?page=home">Log out</a>

        </div>

    </aside>


    <div class="content">

        <header class="page-top">

            <span class="muted">
                Participant workspace / Account Settings
            </span>

            <span class="muted">
                <?= date('d F Y') ?>
            </span>

        </header>


        <main class="dash-main">

            <div class="welcome-row">

                <div>
                    <h1>Account Settings</h1>

                    <p class="muted">
                        Manage your personal information and account security.
                    </p>
                </div>

            </div>


            <?php if ($success !== ''): ?>

                <div class="info-banner">
                    <?= htmlspecialchars($success) ?>
                </div>

            <?php endif; ?>


            <p class="error" id="formError">
                <?= htmlspecialchars($errors['form'] ?? '') ?>
            </p>


            <section class="card panel">

                <h2>Current Account</h2>

                <p>
                    <strong>Name:</strong>

                    <span id="currentName">
                        <?= htmlspecialchars($account['name']) ?>
                    </span>
                </p>

                <p>
                    <strong>Email:</strong>

                    <span id="currentEmail">
                        <?= htmlspecialchars($accountEmail) ?>
                    </span>
                </p>

            </section>


            <section class="card panel settings-card">

                <h2>Personal Information</h2>

                <p class="muted">
                    Leave any field blank if you do not want to update it.
                </p>


                <form
                    class="settings-form"
                    id="settingsForm"
                    data-has-password="<?= !empty($account['password_hash']) ? '1' : '0' ?>"
                    action="index.php?page=participant-account-settings"
                    method="POST">


                    <div class="form-group">

                        <label for="name">New Name</label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Enter your new name"
                            value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">

                        <small class="error" id="nameError">
                            <?= htmlspecialchars($errors['name'] ?? '') ?>
                        </small>

                    </div>


                    <div class="form-group">

                        <label for="email">New Email Address</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your new email"
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

                        <small class="error" id="emailError">
                            <?= htmlspecialchars($errors['email'] ?? '') ?>
                        </small>

                    </div>


                    <h2 class="section-heading">
                        Change Password
                    </h2>

                    <p class="form-note">
                        Only fill these fields if you want to change your password.
                    </p>


                    <div class="form-group">

                        <label for="currentPassword">
                            Current Password
                        </label>

                        <input
                            type="password"
                            id="currentPassword"
                            name="currentPassword"
                            placeholder="Enter current password">

                        <small class="error" id="currentPasswordError">
                            <?= htmlspecialchars($errors['currentPassword'] ?? '') ?>
                        </small>

                    </div>


                    <div class="form-group">

                        <label for="newPassword">
                            New Password
                        </label>

                        <input
                            type="password"
                            id="newPassword"
                            name="newPassword"
                            placeholder="Enter new password">

                        <small class="error" id="newPasswordError">
                            <?= htmlspecialchars($errors['newPassword'] ?? '') ?>
                        </small>

                    </div>


                    <div class="form-group">

                        <label for="confirmPassword">
                            Confirm New Password
                        </label>

                        <input
                            type="password"
                            id="confirmPassword"
                            name="confirmPassword"
                            placeholder="Confirm new password">

                        <small class="error" id="confirmPasswordError">
                            <?= htmlspecialchars($errors['confirmPassword'] ?? '') ?>
                        </small>

                    </div>


                    <button type="submit" class="btn">
                        Save Changes
                    </button>


                </form>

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


</script>

</body>
</html>
