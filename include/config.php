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

if(!isset($_SESSION["last_activity"])){
   regenerateSession();
}else{
    $inactivityLimit = 600; //10 minutes
    if(time() - $_SESSION["last_activity"] > $inactivityLimit){
        regenerateSession();
    }
}

function regenerateSession(){
 session_regenerate_id(true);
 $_SESSION["last_activity"] = time();
}