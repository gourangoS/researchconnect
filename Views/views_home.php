
<?php
function homeSafe($value)
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - ResearchConnect</title>
    <link rel="stylesheet" href="Views/style.css">

    <style>
        .search-row {
            display: flex;
            gap: 8px;
        }

        .search-row input {
            flex: 1;
        }

        .search-row button {
            white-space: nowrap;
        }
    </style>
</head>

<body>

    <header class="topbar">
        <div class="brand">ResearchConnect</div>

        <nav>
            <a href="index.php?page=home">Home</a>
            <a href="index.php?page=browse-studies">Browse Studies</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
        </nav>

        <div>
            <a class="btn" href="index.php?page=login">Log in</a>
            <a class="btn primary" href="index.php?page=register">Register</a>
        </div>
    </header>

    <section class="hero">
        <div>
            <p class="muted">Connecting people. Advancing knowledge.</p>

            <h1>Your participation. The next discovery.</h1>

            <p>
                Connect with meaningful research. Find studies that fit your interests,
                or reach the people who can move your research forward.
            </p>

            <div class="search-row">
                <input type="search" id="searchInput" name="q"
                    placeholder="Search by topic or keyword"
                    aria-label="Search studies by topic or keyword">

                <button class="primary" type="button" id="searchBtn">
                    Search studies
                </button>
            </div>

            <p>
                <a class="btn primary" href="index.php?page=browse-studies">
                    Find a study
                </a>
            </p>

            <p class="muted">
                Free to join · Real research · Your choice to participate
            </p>
        </div>

        <figure>
            <img src="Views/pic.png" alt="Students discussing research in a library">

            <figcaption class="note">
                <strong>Good research starts with people.</strong>
                A growing community of curious minds.
            </figcaption>
        </figure>
    </section>

    <section class="section" id="studies">

        <h2>Small contributions. Meaningful discoveries.</h2>

        <p class="muted" style="display: flex; justify-content: space-between;">
            <span>Explore a few of the studies looking for people like you.</span>
            <a href="index.php?page=browse-studies">Browse all studies</a>
        </p>

        <div class="grid">

            <?php if (!empty($studies)): ?>

                <?php foreach ($studies as $study): ?>

                    <article class="card study-card">

                        <p>
                            <span class="badge">
                                <?= homeSafe($study['category']) ?>
                            </span>

                            <small>
                                <?= homeSafe($study['mode']) ?>
                            </small>
                        </p>

                        <h3>
                            <?= homeSafe($study['title']) ?>
                        </h3>

                        <p class="muted">
                            <?= homeSafe($study['description']) ?>
                        </p>

                        <p class="muted">
                            <?= homeSafe($study['researcher']) ?>
                        </p>

                        <p>
                            <?= homeSafe($study['duration']) ?>
                            ·
                            <?= homeSafe($study['reward']) ?>
                            <br>

                            <?= homeSafe($study['dates']) ?>
                            ·
                            <?= homeSafe($study['location']) ?>
                        </p>

                        <p>
                            <span class="badge published">
                                <?= homeSafe($study['status']) ?>
                            </span>

                            <a class="btn" href="index.php?page=browse-studies">
                                View study
                            </a>
                        </p>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <p>No approved studies available right now.</p>

            <?php endif; ?>

        </div>

        <p id="noResult" style="display:none">
            No studies found.
        </p>

    </section>

    <section class="section" id="about">

        <h2>About</h2>

        <p>
            ResearchConnect lets AIUB researchers publish studies and participants
            discover and apply to them, with Admin validation and role-based access.
        </p>

    </section>

    <section class="section" id="contact">

        <h2>Contact</h2>

        <p>Email: support@researchconnect.example</p>

        <?php if (!empty($errors['save'])): ?>
            <p class="error"><?= homeSafe($errors['save']) ?></p>
        <?php endif; ?>

        <form class="contact-form" id="contactForm"
            action="index.php?page=home#contact" method="post">

            <div class="form-row">
                <label for="name">Full Name</label>

                <input type="text" id="name" name="name"
                    placeholder="Your full name"
                    value="<?= homeSafe($data['name']) ?>">

                <small class="error" id="nameError">
                    <?= homeSafe($errors['name'] ?? '') ?>
                </small>
            </div>

            <div class="form-row">
                <label for="email">Email Address</label>

                <input type="email" id="email" name="email"
                    placeholder="Your email address"
                    value="<?= homeSafe($data['email']) ?>">

                <small class="error" id="emailError">
                    <?= homeSafe($errors['email'] ?? '') ?>
                </small>
            </div>

            <div class="form-row">
                <label for="department">Department</label>

                <select id="department" name="department">
                    <option value="">Select your department</option>

                    <option value="cse" <?= $data['department'] === 'cse' ? 'selected' : '' ?>>
                        Computer Science &amp; Engineering (CSE)
                    </option>

                    <option value="eee" <?= $data['department'] === 'eee' ? 'selected' : '' ?>>
                        Electrical &amp; Electronic Engineering (EEE)
                    </option>

                    <option value="swe" <?= $data['department'] === 'swe' ? 'selected' : '' ?>>
                        Pharmacy
                    </option>

                    <option value="coe" <?= $data['department'] === 'coe' ? 'selected' : '' ?>>
                        Computer Engineering
                    </option>

                    <option value="bba" <?= $data['department'] === 'bba' ? 'selected' : '' ?>>
                        Business Administration (BBA)
                    </option>

                    <option value="english" <?= $data['department'] === 'english' ? 'selected' : '' ?>>
                        English
                    </option>

                    <option value="law" <?= $data['department'] === 'law' ? 'selected' : '' ?>>
                        Law
                    </option>

                    <option value="other" <?= $data['department'] === 'other' ? 'selected' : '' ?>>
                        Other
                    </option>
                </select>

                <small class="error" id="departmentError">
                    <?= homeSafe($errors['department'] ?? '') ?>
                </small>
            </div>

            <div class="form-row">
                <label for="subject">Subject</label>

                <input type="text" id="subject" name="subject"
                    placeholder="What is your message about?"
                    value="<?= homeSafe($data['subject']) ?>">

                <small class="error" id="subjectError">
                    <?= homeSafe($errors['subject'] ?? '') ?>
                </small>
            </div>

            <div class="form-row">
                <label for="message">Message</label>

                <textarea id="message" name="message" rows="5"
                    placeholder="Write your message here"><?= homeSafe($data['message']) ?></textarea>

                <small class="error" id="messageError">
                    <?= homeSafe($errors['message'] ?? '') ?>
                </small>
            </div>

            <button class="primary" type="submit">
                Send message
            </button>

        </form>

    </section>

    <footer>
        &copy; 2026 ResearchConnect &middot;
        American International University-Bangladesh (AIUB) &middot;
        Md Sabbir Hossain &middot; ID: 24-58208-2 &middot;
        <a href="#">Privacy</a> &middot;
        <a href="#">Terms</a> &middot;
        <a href="#">Support</a>
    </footer>

    <div id="toast" class="toast"></div>

    <script src="Views/script.js"></script>

</body>
</html>
