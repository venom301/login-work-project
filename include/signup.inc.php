<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once 'db.inc.php';

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['pwd'];
    $confirm_password = $_POST['confirm_password'];

    // Basic validation
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        die("All fields are required.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }

    if ($password !== $confirm_password) {
        die("Passwords do not match.");
    }

    // Check if username or email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username OR email = :email");
    $stmt->execute([
        ":username" => $username,
        ":email" => $email
    ]);

    if ($stmt->fetch()) {
        die("Username or email already taken.");
    }

    // Hash the password
    $time = [
        'cost' => 12,
    ];

    $hashed_password = password_hash($password, PASSWORD_BCRYPT, $time);

    // Insert new user into the database
    $stmt = $pdo->prepare("INSERT INTO users (username, email, pwd) VALUES (:username, :email, :pwd)");

    try {
        $stmt->execute([
            ":username" => $username,
            ":email" => $email,
            ":pwd" => $hashed_password
        ]);
        header("Location: ../index.php?signup=success");
        exit();
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    die("Invalid request method.");
}
