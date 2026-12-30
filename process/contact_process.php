<?php

require_once __DIR__ . '/../includes/functions.php';

require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    redirectTo('contact.php');

}

verifyCsrf();

$name = trim((string)($_POST['name'] ?? ''));

$email = trim((string)($_POST['email'] ?? ''));

$subject = trim((string)($_POST['subject'] ?? ''));

$message = trim((string)($_POST['message'] ?? ''));

if (
    $name === '' ||
    $subject === '' ||
    $message === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($name) > 100 ||
    strlen($email) > 255 ||
    strlen($subject) > 200 ||
    strlen($message) > 5000
) {

    $_SESSION['contact_status'] =
        "Please enter valid information.";

    redirectTo('contact.php');

}

if (
    isset($_SESSION['last_message']) &&
    time() - $_SESSION['last_message'] < 30
) {

    $_SESSION['contact_status'] =
        "Please wait 30 seconds before sending another message.";

    redirectTo('contact.php');

}

$stmt = $conn->prepare(

    "INSERT INTO contact_messages
    (name, email, subject, message)
    VALUES (?, ?, ?, ?)"

);

$stmt->bind_param(
    "ssss",
    $name,
    $email,
    $subject,
    $message
);

$stmt->execute();

$stmt->close();

$_SESSION['last_message'] = time();

$_SESSION['contact_status'] =
    "Thank you! Your message has been received.";

redirectTo('contact.php');