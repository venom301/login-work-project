<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_email = $_POST["user_email"];
    $pwd = $_POST["pwd"];

    try {
        require_once 'db.inc.php';
        require_once 'login_model.php';
        require_once 'login_contrl.php';

        //ERROR HANDLERS

        $errors = [];

        if (empty($user_email) || empty($pwd)) {
            $errors["empty_input"] = "fill in all fields";
        }

        //store the user
        $result = getUser($pdo, $user_email);

        //we check if the username is wrong or doesn't exist
        if (isUserWrong($result)) {
            $errors["login_incorect"] = "incorrect login info";
        }

        //we check if the username is correct but the password id wrong
        if (!isUserWrong($result) && isPwdWrong($pwd, $result["pwd"])) {
            $errors["login_incorect"] = "incorrect login info";
        }

        require_once 'config.php';

        if ($errors) {
            $_SESSION["errors_login"] = $errors;
            header("Location: ../index.php");
            die();
        }

        //we create a new session id for the user when login in 
        $newsessionid = session_create_id();
        $sessionid = $newsessionid . " " . $result["id"];
        session_id($sessionid);

        $_SESSION["user_id"] = $result["id"];
        $_SESSION["user_username"] = htmlspecialchars($result["username"]);

        $_SESSION["last_regeneration"] = time();

        header("Location: ../index.php?login=success");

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
