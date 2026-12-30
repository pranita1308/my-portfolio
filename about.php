<?php

$pageTitle = "About Me";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

?>

<main class="page container">

    <p class="section-label">GET TO KNOW ME</p>

    <h1 class="section-title">

        About <span>Me</span>

    </h1>

    <div class="two-column">

        <div class="card reveal">

            <h2>Who am I?</h2>

            <p>
                Hello! I am Pranita Mangesh Patil,
                an MCA graduate from Maharashtra, India.
            </p>

            <p>
                I enjoy developing websites, solving
                programming problems and learning new
                technologies.
            </p>

            <p>
                During my web development internship,
                I gained practical exposure to website
                development and improved my technical skills.
            </p>

            <p>
                My goal is to become a skilled software
                developer and contribute to meaningful
                software projects.
            </p>

            <a href="projects.php" class="btn primary">

                View My Work

            </a>

        </div>

        <div class="card reveal">

            <h2>Personal Details</h2>

            <div class="detail">

                <strong>Name</strong>

                <span>Pranita Mangesh Patil</span>

            </div>

            <div class="detail">

                <strong>Qualification</strong>

                <span>MCA</span>

            </div>

            <div class="detail">

                <strong>Location</strong>

                <span>Maharashtra, India</span>

            </div>

            <div class="detail">

                <strong>Languages</strong>

                <span>English, Hindi, Marathi</span>

            </div>

            <div class="detail">

                <strong>Career Interest</strong>

                <span>Software Development</span>

            </div>

            <div class="detail">

                <strong>Availability</strong>

                <span>Open to Work</span>

            </div>

        </div>

    </div>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>