<?php

declare(strict_types=1);

/*show a message or tell a user when he is logged in or logged-out
 using the session id created*/
// function outputUsername(){
//   if (isset($_SESSION["user_id"])){
//     echo "you are logged in as" . " " .$_SESSION["user_username"];
//   }else{
//     echo "You are not logged in";
//   }
// }

//display error from sessions on page of any was found
function checkLoginErrors()
{
    if (isset($_SESSION["errors_login"])) {
        $errors = $_SESSION["errors_login"];

        foreach ($errors as $error) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
             <button
                type="button"
                class="btn-close btn m-0"
                data-bs-dismiss="alert"
                aria-label="Close"></button>' . $error . '</div>';
        }

        unset($_SESSION["errors_login"]);
    } elseif (isset($_GET["login"]) && $_GET["login"] === "success") {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <button
            type="button"
            class="btn-close btn m-0"
            data-bs-dismiss="alert"
            aria-label="Close"></button>
        Signup successful</div>';
    }
}
