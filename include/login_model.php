<?php

declare(strict_types=1);

//select from every column every user from database
function getUser(object $pdo, $user_email)
{
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username OR email = :email;");

    //check for both the username and email
    $stmt->execute([
        ":username" => $user_email,
        ":email" => $user_email
    ]); 

    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result;
}
