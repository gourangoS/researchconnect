<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - ResearchConnect</title>
    <link rel="stylesheet" href="assets/style.css">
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
            <p>Connect with meaningful research. Find studies that fit your interests, or reach the people who can move your research forward.</p>

            <div class="search-row">
                <input type="search" id="searchInput" name="q" placeholder="Search by topic or keyword" aria-label="Search studies by topic or keyword">
                <button class="primary" type="button" id="searchBtn">Search studies</button>
            </div>

            <p>
                <a class="btn primary" href="index.php?page=browse-studies">Find a study</a>
            </p>

            <p class="muted">Free to join · Real research · Your choice to participate</p>
        </div>

        <figure>
            <img src="assets/pic.png" alt="Students discussing research in a library">
            <figcaption class="note">
                <strong>Good research starts with people.</strong> A growing community of curious minds.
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

            <article class="card study-card">
                <p>
                    <span class="badge">Psychology</span>
                    <small>In person</small>
                </p>
                <h3>Sleep &amp; Student Wellbeing</h3>
                <p class="muted">Help us understand how sleep habits shape wellbeing and daily life for university students.</p>
                <p class="muted">Dr. Farhana Rahman - American International University-Bangladesh (AIUB)</p>
                <p>30 minutes · ৳500 bKash<br>2-13 Nov 2026 · AIUB Research Lab</p>
                <p>
                    <span class="badge published">Recruiting participants</span>
                    <a class="btn" href="index.php?page=browse-studies">View study</a>
                </p>
            </article>

            <article class="card study-card">
                <p>
                    <span class="badge">Education</span>
                    <small>In person</small>
                </p>
                <h3>Digital Learning Habits</h3>
                <p class="muted">Share how you use digital tools to study, stay focused and learn something new.</p>
                <p class="muted">Dr. Farhana Rahman - American International University-Bangladesh (AIUB)</p>
                <p>45 minutes · ৳700 bKash<br>9-20 Nov 2026 · AIUB Research Lab</p>
                <p>
                    <span class="badge published">Recruiting participants</span>
                    <a class="btn" href="index.php?page=browse-studies">View study</a>
                </p>
            </article>

            <article class="card study-card">
                <p>
                    <span class="badge">Social Sciences</span>
                    <small>In person</small>
                </p>
                <h3>Urban Spaces &amp; Wellbeing</h3>
                <p class="muted">Explore the connection between everyday city spaces and your sense of wellbeing.</p>
                <p class="muted">Dr. Mahmudul Hasan - American International University-Bangladesh (AIUB)</p>
                <p>60 minutes · ৳1,000 bKash<br>4-18 Nov 2026 · AIUB Research Lab</p>
                <p>
                    <span class="badge published">Recruiting participants</span>
                    <a class="btn" href="index.php?page=browse-studies">View study</a>
                </p>
            </article>

        </div>

        <p id="noResult" style="display:none">No studies found.</p>
    </section>

    <section class="section" id="about">
        <h2>About</h2>
        <p>ResearchConnect lets AIUB researchers publish studies and participants discover and apply to them, with Admin validation and role-based access.</p>
    </section>

    <section class="section" id="contact">
        <h2>Contact</h2>
        <p>Email: support@researchconnect.example</p>

        <form class="contact-form" id="contactForm" action="index.php?page=home#contact" method="post" novalidate>

            <div class="form-row">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="Your full name">
                <small class="error" id="nameError"></small>
            </div>

            <div class="form-row">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Your email address">
                <small class="error" id="emailError"></small>
            </div>

            <div class="form-row">
                <label for="department">Department</label>
                <select id="department" name="department">
                    <option value="">Select your department</option>
                    <option value="cse">Computer Science &amp; Engineering (CSE)</option>
                    <option value="eee">Electrical &amp; Electronic Engineering (EEE)</option>
                    <option value="swe">Pharmacy</option>
                    <option value="coe">Computer Engineering</option>
                    <option value="bba">Business Administration (BBA)</option>
                    <option value="english">English</option>
                    <option value="law">Law</option>
                    <option value="other">Other</option>
                </select>
                <small class="error" id="departmentError"></small>
            </div>

            <div class="form-row">
                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" placeholder="What is your message about?">
                <small class="error" id="subjectError"></small>
            </div>

            <div class="form-row">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" placeholder="Write your message here"></textarea>
                <small class="error" id="messageError"></small>
            </div>

            <button class="primary" type="submit">Send message</button>
        </form>
    </section>

    <footer>
        &copy; 2026 ResearchConnect. All rights reserved.
        <a href="#">Privacy Policy</a> &middot;
        <a href="#">Terms of Service</a> &middot;
        <a href="#">Accessibility</a>
    </footer>
     
     <div id="toast" class="toast"></div>
    <script src="assets/script.js"></script>

</body>

</html>