<?php

ini_set("session.use_only_cookies", 1);
ini_set("session.use_strict_mode", 1);

session_set_cookie_params([
    'lifetime' => 1000, //distroy cookie once the ti,e ellapses
    'domain' => 'localhost', //where the cookie runs
    'path' => '/', //path where the cookie rums
    'secure' => true, //secures the cookie
    'httponly' => true, //tells the cookie to run om https only
]);

session_start();

//check is someone is currently loggedin 
/*if session id on login exist create a session for login 
else generate new id */
if (isset($_SESSION["user_id"])) {//execute during login
    if (!isset($_SESSION["last_regeneration"])) {
        regenerateSessionIdLogin();
    } else {
        $interval = 60 * 30;
        if (time() - $_SESSION["last_regeneration"] >= $interval) {
           regenerateSessionIdLogin();
        }
    }
} else {//execute during signup
    if (!isset($_SESSION["last_regeneration"])) {
        regenerateSessionId();
    } else {
        $interval = 60 * 30;
        if ((time() - $_SESSION["last_regeneration"]) >= $interval) {
            regenerateSessionId();
        }
    }
}

function regenerateSessionIdLogin()
{
    session_regenerate_id(true);

    $userid = $_SESSION["user_id"];
    $newsessionid = session_create_id();
    $sessionid = $newsessionid . "_" . $userid;
    session_id($sessionid);

    $_SESSION["last_regeneration"] = time();
}

function regenerateSessionId()
{
    session_regenerate_id(true);
    $_SESSION["last_regeneration"] = time();
}