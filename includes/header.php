<?php

require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? 'Home';

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Pranita Mangesh Patil, MCA graduate and junior software developer. Explore my projects, technical skills and experience.">

    <meta name="author"
          content="Pranita Mangesh Patil">

    <title>
        <?= e($pageTitle) ?> | Pranita Patil
    </title>

    <link rel="stylesheet"
          href="<?= url('assets/css/style.css') ?>">

    <link rel="stylesheet"
          href="<?= url('assets/css/responsive.css') ?>">

    <link rel="stylesheet"
          href="<?= url('assets/css/animation.css') ?>">

    <link rel="stylesheet"
          href="<?= url('assets/css/education.css') ?>?v=2">

    <link rel="stylesheet"
          href="<?= url('assets/css/footer.css') ?>?v=1">

    <script>
        try {
            if (localStorage.getItem("theme") === "light") {
                document.documentElement.classList.add("light");
            }
        } catch (error) {}
    </script>
    

      <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


</head>

<body>

<div class="background-glow"></div>