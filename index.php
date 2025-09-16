<?php
require_once './include/config.php';
require_once './include/signup_view.php';
require_once './include/login_view.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/bootstrap.css">
    <link rel="stylesheet" href="./styles/main.css">
    <script src="./js/bootstrap.js"></script>
    <title>log in system</title>
</head>

<body>

    <header>
        <nav class="navbar navbar-expand navbar-dark bg-dark">
            <div class="container">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active px-3" href="#" id="show-signup">Sign Up</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="#" id="show-login">Login</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <div class="container mt-2 signup">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="mt-1 mb-3 text-center">Sign Up</h2>
                <form action="./include/signup.inc.php" method="post">

                    <?php
                    checkSignedUpErrors();
                    ?>

                    <div class="mb-3">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control text-bg-dark border-0" id="username" name="username" placeholder="Username">
                            <label for="username" class="text-light">Username</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control text-bg-dark border-0" id="email" name="email" placeholder="Email address">
                            <label for="email" class="text-light">Email address</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="password" class="form-control text-bg-dark border-0"" id=" password" name="pwd" placeholder="Password">
                            <label for="password" class="text-light">Password</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="password" class="form-control text-bg-dark border-0"" id=" confirm_password" name="con_pwd" placeholder="Confirm Password">
                            <label for="confirm_password" class="text-light">Confirm Password</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Sign Up</button>
                </form>
            </div>
        </div>
    </div>

    <div class="container mt-3 login" style="display: none;">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="mt-1 mb-3 text-center">login</h2>
                <form action="./include/login.inc.php" method="post">

                    <?php
                    checkLoginErrors()
                    ?>

                    <div class="mb-3">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control text-bg-dark border-0" id="username" name="user_email" placeholder="Username">
                            <label for="username" class="text-light">Username or email</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="password" class="form-control text-bg-dark border-0"" id=" password" name="pwd" placeholder="Password">
                            <label for="password" class="text-light">Password</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">login</button>
                </form>
            </div>
        </div>
    </div>

    <script src="./scripts/index.js"></script>
</body>

</html>