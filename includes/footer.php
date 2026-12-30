<?php

// Add your professional contact details here

$email = "pranitapatil1308@gmail.com";
$github = "";
$linkedin = "";
$instagram = "";
$whatsapp = "";

?>

<footer class="portfolio-footer">

    <div class="footer-gradient"></div>

    <div class="container">

        <div class="footer-grid">

            <!-- Logo and Introduction -->

            <div class="footer-brand">

                <a href="<?= url('index.php') ?>">

                    <img
                        src="<?= url('assets/images/logo/pranita-logo.png') ?>"
                        alt="Pranita Patil"
                        class="footer-logo">

                </a>

                <h3>Junior Software Developer</h3>

                <p>
                    Passionate about developing responsive
                    websites, database-driven applications
                    and practical software solutions.
                </p>

            </div>


            <!-- Contact Information -->

            <div class="footer-contact">

                <h3 class="footer-heading">
                    Get In Touch
                </h3>

                <!-- Location -->

                <div class="footer-location">

                    <a href="https://www.google.com/maps/search/?api=1&query=Lanja%2C+Ratnagiri%2C+Maharashtra%2C+India"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="footer-contact-item">

                        <i class="fa-solid fa-location-dot"></i>

                        <span>Lanja, Ratnagiri, Maharashtra, India</span>

                    </a>

                </div>


                <!-- Email -->

                <?php if ($email !== ''): ?>

                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to=<?= e($email) ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="footer-contact-item">

                        <i class="fa-solid fa-envelope"></i>

                        <span><?= e($email) ?></span>

                    </a>

                <?php endif; ?>


                <!-- Availability -->
                <div>
                <a href="<?= url('skills.php') ?>"
                 class="footer-contact-item">
                    <i class="fa-solid fa-briefcase"></i>  
                <span> Open to Opportunities</span>
                </a>
                </div>


                <!-- Contact Page -->

                <a href="<?= url('contact.php') ?>"
                   class="footer-contact-item">

                    <i class="fa-solid fa-paper-plane"></i>

                    <span>Send a Message</span>

                </a>

            </div>


            <!-- Social Media -->

            <div class="footer-connect">

                <h3 class="footer-heading">
                    Connect With Me
                </h3>

                <div class="social-links">

                    <!-- GitHub -->

                    <?php if (validLink($github)): ?>

                        <a href="<?= e($github) ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="social-icon github"
                           aria-label="GitHub"
                           title="GitHub">

                            <i class="fa-brands fa-github"></i>

                        </a>

                    <?php endif; ?>


                    <!-- LinkedIn -->

                    <?php if (validLink($linkedin)): ?>

                        <a href="<?= e($linkedin) ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="social-icon linkedin"
                           aria-label="LinkedIn"
                           title="LinkedIn">

                            <i class="fa-brands fa-linkedin-in"></i>

                        </a>

                    <?php endif; ?>


                    <!-- Instagram (unchanged) -->

                    <?php if (validLink($instagram)): ?>

                        <a href="<?= e($instagram) ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="social-icon instagram"
                           aria-label="Instagram"
                           title="Instagram">

                            <i class="fa-brands fa-instagram"></i>

                        </a>

                    <?php endif; ?>


                    <!-- WhatsApp (unchanged) -->

                    <?php if (preg_match('/^[0-9]{8,15}$/', $whatsapp)): ?>

                        <a href="https://wa.me/<?= e($whatsapp) ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="social-icon whatsapp"
                           aria-label="WhatsApp"
                           title="WhatsApp">

                            <i class="fa-brands fa-whatsapp"></i>

                        </a>

                    <?php endif; ?>

                </div>


                <!-- Resume Download -->

                <?php if (
                    is_file(__DIR__ . '/../assets/resume/Pranita_Patil.pdf')
                ): ?>

                    <a href="<?= url('assets/resume/Pranita_Patil.pdf') ?>"
                       class="footer-resume"
                       download="Pranita_Patil_Resume.pdf">

                        <i class="fa-solid fa-download"></i>

                        Download Resume

                    </a>

                <?php else: ?>

                    <a href="<?= url('experience.php') ?>"
                       class="footer-resume">

                        Let's Collaborate ↗

                    </a>

                <?php endif; ?>

            </div>

        </div>


        <!-- Footer Bottom -->

        <div class="footer-bottom">

            <p>
                &copy; <?= date('Y') ?>
                <span>Pranita Mangesh Patil</span>.
                All Rights Reserved.
            </p>

            <p class="footer-credit">

                Built with

                <i class="fa-solid fa-heart"></i>

                and Code

            </p>

            <a href="#"
               class="footer-top-button"
               aria-label="Back to top"
               title="Back to top">

                <i class="fa-solid fa-arrow-up"></i>

            </a>

        </div>

    </div>

</footer>


<script src="<?= url('assets/js/script.js') ?>"></script>

<script src="<?= url('assets/js/animation.js') ?>"></script>

</body>
</html>
```