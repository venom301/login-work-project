<?php

declare(strict_types=1);

//check if inputs are empty
function isInputEmpty($user_email, $pwd)
{
    if (empty($user_email) || empty($pwd) ) {
        return true;
    } else {
        return false;
    }
}

//check if user exist
function isUserWrong(bool|array $result)
{
    if (!$result) {
        return true;
    } else {
        return false;
    }
}

//check if password exist
function isPwdWrong($pwd, $hashedpassword)
{
    if (!password_verify($pwd, $hashedpassword)) {
        return true;
    } else {
        return false;
    }
}
