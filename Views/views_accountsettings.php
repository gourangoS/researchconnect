<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings - ResearchConnect</title>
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
                    <a href="index.php?page=my-applications">My Applications</a>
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
                <span class="avatar" id="sidebarAvatar"><?= htmlspecialchars($initials) ?></span>
                <div>
                    <strong id="sidebarName"><?= htmlspecialchars($account['name']) ?></strong>
                    <span class="muted">Participant</span>
                </div>
            </div>

            <a href="index.php?page=login">Log out</a>

        </div>

    </aside>

    <div class="content">

        <header class="page-top">
            <span class="muted">
                Participant workspace / Account Settings
            </span>
            <span class="muted">16 October 2026</span>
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

            <section class="card panel">

                <h2>Current account</h2>

                <p><strong>Name:</strong> <span id="currentName"><?= htmlspecialchars($account['name']) ?></span></p>
                <p><strong>Email:</strong> <span id="currentEmail"><?= htmlspecialchars($account['email']) ?></span></p>

            </section>

            <section class="card panel settings-card">

                <h2>Personal Information</h2>

                <p class="muted">
                    Leave any field blank if you do not want to update it.
                </p>

                <form class="settings-form" id="settingsForm" action="index.php?page=participant-account-settings" method="post" novalidate>

                    <div class="form-group">
                        <label for="name">New Name</label>
                        <input type="text" id="name" name="name"
                            placeholder="Enter your new name">
                        <small class="error" id="nameError"></small>
                    </div>

                    <div class="form-group">
                        <label for="email">New Email Address</label>
                        <input type="email" id="email" name="email"
                            placeholder="Enter your new email">
                        <small class="error" id="emailError"></small>
                    </div>

                    <h2 class="section-heading">Change Password</h2>

                    <p class="form-note">
                        Only fill these fields if you want to change your password.
                    </p>

                    <div class="form-group">
                        <label for="currentPassword">Current Password</label>
                        <input type="password" id="currentPassword" name="currentPassword"
                            placeholder="Enter current password">
                        <small class="error" id="currentPasswordError"></small>
                    </div>

                    <div class="form-group">
                        <label for="newPassword">New Password</label>
                        <input type="password" id="newPassword" name="newPassword"
                            placeholder="Enter new password">
                        <small class="error" id="newPasswordError"></small>
                    </div>

                    <div class="form-group">
                        <label for="confirmPassword">Confirm New Password</label>
                        <input type="password" id="confirmPassword" name="confirmPassword"
                            placeholder="Confirm new password">
                        <small class="error" id="confirmPasswordError"></small>
                    </div>

                    <small class="error" id="formError"></small>

                    <button type="submit" class="btn">
                        Save Changes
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