
<?php

require_once __DIR__ . "/auth.php";

// Protect dashboard
if (!isLoggedIn()) {
    header("Location: login.html");
    exit;
}

// 15-minute inactivity timeout
$timeout = 900;

if (
    !isset($_SESSION["last_activity"]) ||
    (time() - $_SESSION["last_activity"]) > $timeout
) {
    logoutUser();
    header("Location: login.html?timeout=1");
    exit;
}

$_SESSION["last_activity"] = time();

$username = htmlspecialchars($_SESSION["username"]);
$role = htmlspecialchars($_SESSION["role"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Faiza | Penetration Tester</title>

    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="portfolio-body">

    <main class="portfolio-wrapper">

        <!-- Navigation -->
        <nav class="portfolio-nav">

            <a href="#home" class="brand">
                F<span>AI</span>ZA INA ABDI<span>RI</span>ZAK.
            </a>

            <div class="nav-links">
                <a href="#home">HOME</a>
                <a href="#about">ABOUT</a>
                <a href="#skills">SKILLS</a>
                <a href="#projects">PROJECTS</a>
                <a href="#contact">CONTACT</a>
            </div>

           <form action="logout.php" method="POST">
    <button type="submit" class="logout-button">
        LOG OUT ↗
    </button>
</form>

        </nav>

        <!-- Hero -->
        <section class="portfolio-hero" id="home">

            <div class="hero-content">

                <p class="eyebrow">
                    <span></span>
                    CYBERSECURITY • PENETRATION TESTING
                </p>

                <h1>
                    SECURING<br>
                    THE DIGITAL<br>
                    <span>WORLD.</span>
                </h1>

                <p class="hero-description">
                    Hello, I'm Faiza Abdirizak Farah.
                    An IT student passionate about cybersecurity,
                    ethical hacking and penetration testing.
                    I explore vulnerabilities to help build
                    safer digital systems.
                </p>

                <div class="hero-buttons">
                    <a href="#about" class="primary-btn">
                        DISCOVER MORE ↗
                    </a>

                    <a href="#projects" class="secondary-btn">
                        MY PROJECTS
                    </a>
                </div>

            </div>

            <!-- Profile image -->
            <div class="hero-image">

                <div class="image-circle"></div>

                <img
                    src="assets/faiza-profile_webp.png"
                    alt="Faiza Abdirizak Farah"
                    class="profile-photo"
                >

                <div class="image-label">
                    <span>01 /</span> CYBERSECURITY ANALYST
                </div>

            </div>

            <!-- <div class="hero-bottom-text">
                FAIZA ABdirizak FARAH — CYBERSECURITY
            </div> -->

        </section>

        <!-- About -->
        <section class="portfolio-section" id="about">

            <p class="section-label">01 / ABOUT ME</p>

            <h2>CURIOUS MIND.<br>
                <span>SECURITY FIRST.</span>
            </h2>

            <p>
                I am an Information Technology student at
                Jamhuuriya University, developing my skills
                in cybersecurity, vulnerability assessment,
                application security and digital forensics.
            </p>

        </section>

        <!-- Skills -->
        <section class="portfolio-section" id="skills">

            <p class="section-label">02 / TECHNICAL SKILLS</p>

            <h2>MY SECURITY TOOLKIT</h2>

            <div class="skill-grid">

                <div>Nmap</div>
                <div>Wireshark</div>
                <div>Kali Linux</div>
                <div>Burp Suite</div>
                <div>Postman</div>
                <div>Python</div>
                <div>PHP & MySQL</div>
                <div>Network Security</div>

            </div>

        </section>

        <!-- Projects -->
        <section class="portfolio-section" id="projects">

            <p class="section-label">03 / EXPERIENCE & PROJECTS</p>

            <h2>LEARNING BY DOING.</h2>

            <div class="project-grid">

                <article>
                    <span>01</span>
                    <h3>API SECURITY</h3>
                    <p>
                        Application Security and API Pentesting
                        internship projects.
                    </p>
                </article>

                <article>
                    <span>02</span>
                    <h3>CYBER FORENSICS</h3>
                    <p>
                        Digital evidence examination and
                        forensic investigation practice.
                    </p>
                </article>

                <article>
                    <span>03</span>
                    <h3>NETWORK SECURITY</h3>
                    <p>
                        Networking, Linux and security lab
                        exercises.
                    </p>
                </article>

            </div>

        </section>

        <!-- Contact -->
        <section class="portfolio-section" id="contact">

            <p class="section-label">04 / CONTACT</p>

            <h2>LET'S CONNECT.</h2>

            <p>
                Interested in cybersecurity, collaboration
                and new opportunities.
            </p>

        </section>

        <footer class="portfolio-footer">
            © 2026 FAIZA ABdirizak FARAH.
            BUILT WITH PASSION FOR CYBERSECURITY.
        </footer>

    </main>

    <script src="assets/script.js"></script>

</body>
</html>
