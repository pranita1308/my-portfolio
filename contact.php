<?php

$pageTitle = "Contact";

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

?>

<main class="page container">

    <p class="section-label">LET'S CONNECT</p>

    <h1 class="section-title">

        Contact <span>Me</span>

    </h1>

    <div class="two-column">

        <div class="card reveal">

            <h2>Let's work together.</h2>

            <p>
                I am open to software development opportunities,
                internships and professional collaborations.
            </p>

            <div class="detail">

                <strong>Location</strong>

                <span>Maharashtra, India</span>

            </div>

            <div class="detail">

                <strong>Interested In</strong>

                <span>Software Development</span>

            </div>

            <div class="detail">

                <strong>Status</strong>

                <span>Open to Work</span>

            </div>

        </div>

        <div class="card reveal">

            <?php if (isset($_SESSION['contact_status'])): ?>

                <div class="notice">

                    <?= e($_SESSION['contact_status']) ?>

                </div>

                <?php unset($_SESSION['contact_status']); ?>

            <?php endif; ?>

            <form action="process/contact_process.php"
                  method="POST">

                <input type="hidden"
                       name="csrf"
                       value="<?= e(csrfToken()) ?>">

                <label for="name">Full Name</label>

                <input type="text"
                       name="name"
                       id="name"
                       maxlength="100"
                       placeholder="Enter your name"
                       required>

                <label for="email">Email Address</label>

                <input type="email"
                       name="email"
                       id="email"
                       maxlength="255"
                       placeholder="Enter your email"
                       required>

                <label for="subject">Subject</label>

                <input type="text"
                       name="subject"
                       id="subject"
                       maxlength="200"
                       placeholder="Enter subject"
                       required>

                <label for="message">Message</label>

                <textarea name="message"
                          id="message"
                          rows="5"
                          maxlength="5000"
                          placeholder="Write your message"
                          required></textarea>

                <button type="submit" class="btn primary">

                    Send Message ↗

                </button>

            </form>

        </div>

    </div>
    

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>