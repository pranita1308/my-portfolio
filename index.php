<?php

$pageTitle = "Home";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

?>

<main>

    <section class="hero container">

        <div class="hero-content">

            <div class="availability">

                <span class="status-dot"></span>

                Open to Work

            </div>

            <p class="hero-intro">

                Hello, my name is

            </p>

            <h1>

                Pranita
                <span class="gradient-text">Patil.</span>

            </h1>

            <h2 class="typing-heading">

                I'm a

                <span id="typingText">
                    Software Developer
                </span>

                <span class="cursor">|</span>

            </h2>

            <p class="hero-description">

                I am an MCA graduate passionate about
                building responsive websites and practical
                software applications using PHP, MySQL,
                Python and JavaScript.

            </p>

            <div class="hero-buttons">

                <a href="projects.php" class="btn primary">

                    Explore Projects ↗

                </a>

                <?php if (is_file(__DIR__ . '/assets/resume/Pranita_Patil.pdf')): ?>

                    <a href="assets/resume/Pranita_Patil.pdf"
                       class="btn secondary"
                       download>

                        Download Resume ↓

                    </a>

                <?php else: ?>

                    <a href="contact.php" class="btn secondary">

                        Contact Me

                    </a>

                <?php endif; ?>

            </div>

        </div>

        <div class="hero-visual">

            <div class="profile-ring">

                <div class="profile-frame">

                    <?php if (is_file(__DIR__ . '/assets/images/profile/pranita.jpg')): ?>

                        <img src="assets/images/profile/pranita.jpeg"
                             alt="Pranita Patil">

                    <?php else: ?>

                        <span class="profile-initials">PP</span>

                    <?php endif; ?>

                </div>

            </div>

            <div class="floating-card card-one">

                &lt;/&gt; Developer

            </div>

            <div class="floating-card card-two">

                PHP + MySQL

            </div>

            <div class="floating-card card-three">

                MCA Graduate

            </div>

        </div>

    </section>


    <section class="section container reveal">

        <p class="section-label">WHAT I DO</p>

        <h2 class="section-title">

            My <span>Expertise</span>

        </h2>

        <div class="grid">

            <article class="card">

                <div class="card-icon">&lt;/&gt;</div>

                <h3>Frontend Development</h3>

                <p>
                    Building responsive and accessible
                    interfaces using HTML, CSS and JavaScript.
                </p>

            </article>

            <article class="card">

                <div class="card-icon">{ }</div>

                <h3>Backend Development</h3>

                <p>
                    Developing application functionality
                    using PHP and working with databases.
                </p>

            </article>

            <article class="card">

                <div class="card-icon">SQL</div>

                <h3>Database Management</h3>

                <p>
                    Designing tables, writing SQL queries
                    and connecting applications to MySQL.
                </p>

            </article>

        </div>

    </section>


<section class="section container reveal">

    <div class="cta">

        <p class="section-label">
            OPEN TO OPPORTUNITIES
        </p>

        <h2>
            Looking for a
            <span class="gradient-text">
                Dedicated Developer?
            </span>
        </h2>

        <p>
            Open to new opportunities, meaningful collaborations and challenges that inspire creativity and continuous learning.
        </p>

        <div class="hero-buttons"
             style="justify-content: center;">

            <a href="contact.php" class="btn primary">
                Get In Touch ↗
            </a>

            <a href="assets/resume/Pranita_Patil_.pdf"
            class="btn secondary"
            download="Pranita_Patil.pdf">
                Download Resume ↓
            </a>

        </div>

    </div>

</section>



</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>