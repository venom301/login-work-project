<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $pwd = $_POST["pwd"];
    $con_pwd = $_POST["con_pwd"];

    try {

        require_once 'db.inc.php';
        require_once 'signup_module.php';
        require_once 'signup_contrl.php';

        //ERROR HANDLERS
        $errors = [];

        if (empty($username) || empty($email) || empty($pwd)) {
            $errors["empty_input"] = "fill in all fields";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["invalid_email"] = "invalid email used";
        }
        if (isUsernameTaken($pdo, $username)) {
            $errors["username_taken"] = "user already exists";
        }
        if (isEmailRegistered($pdo, $email)) {
            $errors["email_used"] = "email already exist";
        }
        if($pwd !== $con_pwd){
            $errors["password_mismatch"] = "passwords must match";
        }

        require_once 'config.php';

        if ($errors) {
            $_SESSION["errors_signup"] = $errors;

            $signupdata = [
                "username" => $username,
                "email" => $email
            ];
            $_SESSION["signup_data"] = $signupdata;

            header("Location: ../index.php");
            die();
        }

        createUser($pdo, $username, $email, $pwd);

        header("Location: ../index.php?signup=success");

        $pdo = null;
        $stmt = null;

        die();
    } catch (PDOException $e) {
        die("Query failed" .  $e->getMessage());
    }
} else {
    header("Location: ../index.php");
    die();
}
