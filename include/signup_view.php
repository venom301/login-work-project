<?php

declare(strict_types=1);

function checkSignedUpErrors()
{
    if (isset($_SESSION["errors_signup"])) {
        $errors =  $_SESSION["errors_signup"];

        echo "<br>";

        foreach ($errors as $error) {
            echo '<div class="alert alert-danger alert-dismissible fade show " role="alert">
             <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close"></button>' . $error . '</div>';
        }

        unset($_SESSION["errors_signup"]);
    } elseif (isset($_GET["signup"]) && $_GET["signup"] == "success") {
        echo "<br>";
        echo '<div class="alert alert-success" role="alert">Signup successful</div>';
    }
}