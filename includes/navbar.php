<?php

$currentPage = basename($_SERVER['SCRIPT_NAME']);

$menu = [
    'index.php' => 'Home',
    'about.php' => 'About',
    'education.php' => 'Education',
    'skills.php' => 'Skills',
    'experience.php' => 'Experience',
    'projects.php' => 'Projects',
    'certificates.php' => 'Certificates',
    'contact.php' => 'Contact'
];

?>

<header class="navbar">

    <div class="nav-container">

       <a href="<?= url('index.php') ?>">
        <img src="<?= url('assets/images/logo/pranita-logo.png') ?>"
         alt="Pranita Patil"
         style="width: 200px; height: auto;">
    </a>

        <nav id="navMenu" class="nav-menu">

            <?php foreach ($menu as $file => $label): ?>

                <a href="<?= url($file) ?>"
                   class="<?= $currentPage === $file ? 'active' : '' ?>">

                    <?= e($label) ?>

                </a>

            <?php endforeach; ?>

        </nav>

        <div class="nav-actions">

            <button id="themeToggle"
                    class="icon-button"
                    type="button"
                    aria-label="Change color theme">
                ☀
            </button>

            <button id="menuToggle"
                    class="icon-button menu-toggle"
                    type="button"
                    aria-label="Open navigation"
                    aria-controls="navMenu"
                    aria-expanded="false">
                ☰
            </button>

        </div>

    </div>

</header>