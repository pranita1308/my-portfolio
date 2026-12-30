<?php

if (PHP_SAPI !== 'cli') {

    http_response_code(404);

    exit;

}

require_once __DIR__ . '/../config/database.php';

$count = $conn->query(
    "SELECT COUNT(*) FROM admin"
)->fetch_row()[0];

if ($count > 0) {

    exit("An administrator already exists.\n");

}

echo "Enter username: ";

$user = trim(fgets(STDIN));

echo "Enter email: ";

$email = trim(fgets(STDIN));

echo "Enter password (minimum 12 characters): ";

$pass = rtrim(fgets(STDIN), "\r\n");

if (
    $user === '' ||
    strlen($user) > 100 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($email) > 255 ||
    strlen($pass) < 12 ||
    strlen($pass) > 72
) {

    exit("Invalid details.\n");

}

$hash = password_hash($pass, PASSWORD_DEFAULT);

$stmt = $conn->prepare(

    "INSERT INTO admin
    (username, email, password_hash)
    VALUES (?, ?, ?)"

);

$stmt->bind_param("sss", $user, $email, $hash);

$stmt->execute();

echo "Admin account created successfully.\n";