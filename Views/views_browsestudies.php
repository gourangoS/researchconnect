
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Studies - ResearchConnect</title>
    <link rel="stylesheet" href="Views/style.css">
</head>

<body>

    <header class="topbar">
        <div class="brand">ResearchConnect</div>

        <nav>
            <a href="index.php?page=home">Home</a>
            <a href="index.php?page=browse-studies" class="active">Browse Studies</a>
            <a href="index.php?page=home#about">About</a>
            <a href="index.php?page=home#contact">Contact</a>
        </nav>

        <div>
            <a class="btn" href="index.php?page=login">Log in</a>
            <a class="btn primary" href="index.php?page=register">Register</a>
        </div>
    </header>

    <main class="section">

        <h1>Find your next study</h1>

        <p class="muted intro">
            Explore research that matches your interests, schedule and experience.
        </p>

        <div class="info-banner">
            <span class="info-icon">i</span>

            <div>
                <strong>You are browsing as a guest.</strong>

                <p class="muted">
                    Review the details and eligibility of each study. To apply, please
                    <a href="index.php?page=login">log in</a>
                    or
                    <a href="index.php?page=register">create a participant account</a>.
                    Taking part is always your choice.
                </p>
            </div>
        </div>

        <?php if (!empty($errors)): ?>

            <div class="error">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>

        <form id="filters" class="toolbar" method="GET" action="index.php">

            <input type="hidden" name="page" value="browse-studies">

            <div class="search-box">
                <span class="search-icon"></span>

                <input
                    type="search"
                    id="filterSearch"
                    name="q"
                    maxlength="100"
                    value="<?= htmlspecialchars($search) ?>"
                    placeholder="Search studies by title, topic or researcher"
                    aria-label="Search studies by title, topic or researcher">
            </div>

            <select name="category" id="filterCategory">

                <option value="">All categories</option>

                <?php
                $categories = [
                    'Psychology',
                    'Education',
                    'Social Sciences',
                    'Neuroscience',
                    'Health',
                    'Technology'
                ];
                ?>

                <?php foreach ($categories as $cat): ?>

                    <option value="<?= htmlspecialchars($cat) ?>"
                        <?= $category === $cat ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <select name="mode" id="filterMode">

                <option value="">All modes</option>

                <option value="In person"
                    <?= $mode === 'In person' ? 'selected' : '' ?>>
                    In person
                </option>

            </select>

            <select name="compensation" id="filterCompensation">

                <option value="">Compensation</option>

                <option value="under500"
                    <?= $compensation === 'under500' ? 'selected' : '' ?>>
                    Under ৳500
                </option>

                <option value="500to1000"
                    <?= $compensation === '500to1000' ? 'selected' : '' ?>>
                    ৳500–৳1,000
                </option>

            </select>

            <select name="sort" id="sortSelect">

                <option value="recent"
                    <?= $sort === 'recent' ? 'selected' : '' ?>>
                    Sort by: Most recent
                </option>

                <option value="title"
                    <?= $sort === 'title' ? 'selected' : '' ?>>
                    Sort by: Title
                </option>

            </select>

            <button type="submit" class="btn primary">Search</button>

        </form>

        <div class="count-row">

            <strong id="countText">
                <?= count($studies) ?> studies found
            </strong>

        </div>

        <div class="study-grid">

            <?php if (!empty($studies)): ?>

                <?php foreach ($studies as $s): ?>

                    <article class="study-card">

                        <div class="card-top">

                            <span class="badge cat">
                                <?= htmlspecialchars($s['category']) ?>
                            </span>

                            <small class="mode">
                                <?= htmlspecialchars($s['mode']) ?>
                            </small>

                        </div>

                        <h3>
                            <?= htmlspecialchars($s['title']) ?>
                        </h3>

                        <p class="muted study-desc">
                            <?= htmlspecialchars($s['description']) ?>
                        </p>

                        <p class="muted small study-by">
                            <?= htmlspecialchars($s['researcher']) ?>
                            · American International University-Bangladesh (AIUB)
                        </p>

                        <p class="study-meta">
                            <?= htmlspecialchars($s['duration']) ?>
                            ·
                            <?= htmlspecialchars($s['reward']) ?>

                            <br>

                            <?= htmlspecialchars($s['dates']) ?>
                            ·
                            <?= htmlspecialchars($s['location']) ?>
                        </p>

                        <div class="card-foot">

                            <span class="badge published">
                                <?= htmlspecialchars($s['status']) ?>
                            </span>

                            <a class="btn" href="index.php?page=study-details">
                                View study
                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <p id="noResult">
                    No studies found.
                </p>

            <?php endif; ?>

        </div>

        <div class="pager panel-foot">

            <span class="muted">
                Showing <?= count($studies) ?> results
            </span>

        </div>

    </main>

    <footer>
        &copy; 2026 ResearchConnect. All rights reserved.

        American International University-Bangladesh (AIUB) &middot;
        Md Sabbir Hossain &middot; ID: 24-58208-2 &middot;

        <a href="#">Privacy Policy</a> &middot;
        <a href="#">Terms of Service</a> &middot;
        <a href="#">Accessibility</a>
    </footer>

    <script src="Views/script.js"></script>

</body>

</html>
