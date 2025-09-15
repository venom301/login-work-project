<?php

declare(strict_types=1);

//check if any input is empty
function isInputEmpty($username, $email, $pwd){
    if(empty($username) || empty($email) || empty($pwd)){
        return true;
    }else{
        return false;
    }
}

//check if email is valid
function isEmailValid($email){
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        return true;
    }else{
        return false;
    }
}

//check is username already exist
/*using the fuction we check if user already exist */
function isUsernameTaken(object $pdo, $username){
    if(getUsername($pdo, $username)){
        return true;
    }else{
        return false;
    }
}

//check if email is registered or already exist in the database
function isEmailRegistered(object $pdo, $email){
     if(getEmail($pdo, $email)){
        return true;
    }else{
        return false;
    }
}

/*create the user after data has been stored in database */
function createUser(object $pdo, $username, $email, $pwd){
   setUser($pdo, $username, $email, $pwd);
}