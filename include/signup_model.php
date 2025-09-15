<?php

declare(strict_types=1);

function getUsername(object $pdo, $username)
{
    $stmt = $pdo->prepare("SELECT username FROM users WHERE username = :username;");

    $stmt->execute([
        ":username" => $username
    ]);

    $result = $stmt->fetch(PDO::FETCH_ASSOC); //to fetch only one data instead of all
    return $result;
}

/*we get the email from the table and declare the pdo as an obeject
in our function then we prepare the stament  */
function getEmail(object $pdo, $email)
{
    $stmt = $pdo->prepare("SELECT email FROM users WHERE email = :email;");

    $stmt->execute([
        ":email" => $email
    ]);

    $result = $stmt->fetch(PDO::FETCH_ASSOC); //to fetch only one data instead of all
    return $result;
}

/*Sending data to database using a function
and hashing the passsword*/
function setUser(object $pdo, $username, $email, $pwd)
{
    $stmt = $pdo->prepare("INSERT INTO users(username, email, pwd) VALUES
    (:username, :email, :pwd);");

    $options = [
        "cost" => 12
    ];
    $hashedpassword = password_hash($pwd, PASSWORD_BCRYPT, $options);

    $stmt->execute([
        ":username" => $username,
        ":email" => $email,
        ":pwd" => $hashedpassword
    ]); 
}
