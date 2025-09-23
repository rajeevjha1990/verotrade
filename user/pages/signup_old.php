<!doctype html>
<html lang="en">
<?php include_once("application-top.php"); ?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Veron Invest</title>
    <link rel="stylesheet" href="style.css">
    <!-- tailwind css -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <!-- bootstrap css -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<style>
    .form-main{
    display: flex;
    justify-content: center;
    align-items: center;
    height:100vh;
    width: 100vw;
}
.row{
    justify-self: center;
    width:60%;
    align-self: center;
    border-radius: 5px;
    border: 2px solid  rgb(20, 76, 172);
    padding: 2%;
}
@media (max-width: 780px) {
.row{
     width:80%;
}
}

.col{
    padding: 2.5px;
} 

</style>
<body>

    <div class="form-main">

        <form action="signup_action.php" method="post">
            <div class="row ">
                <h2 class="text-center pb-2">Register Now</h2>
                <?php if (isset($_SESSION['signup_errors'])) { ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($_SESSION['signup_errors'] as $error): ?>
                                <li>
                                    <?= htmlspecialchars($error) ?>
                                </li>
                            <?php endforeach; unset($_SESSION['signup_errors']);?>
                        </ul>
                    </div>
                <?php } ?>
                <?php if (isset($_SESSION['signup_success'])) { ?>
                    <div class="alert alert-success">
                        <ul class="mb-0">
                            <?php $success = $_SESSION['signup_success'];  ?>
                                <li>
                                    <?= htmlspecialchars($success) ?>
                                </li>
                        </ul>
                    </div>
                <?php }unset($_SESSION['signup_success']); ?>
                <div class="col-lg-6 col-sm-12 mb-2">
                    <label for="first"> First Name*</label>
                    <input type="text" name="first" id="first" class="form-control" placeholder="First name" aria-label="First name" required>
                </div>
                <div class="col-lg-6 col-sm-12">
                    <label for="last">Last Name</label>
                    <input type="text" name="last" id="last" class="form-control" placeholder="Last name" aria-label="Last name">
                </div>

                <div class="col-12 pt-2 mb-2">
                    <label for="email">Email*</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="Email" aria-label="Email" required>
                </div>
                <div class="col-lg-6 col-sm-12 mb-2">
                    <label for="password">Password*</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Password" aria-label="pass" required>
                </div>
                <div class="col-lg-6 col-sm-12 mb-2">
                    <label for="conpassword">Confirm Passwor*</label>
                    <input type="text" name="conpassword" id="conpassword" class="form-control" placeholder="Confirm Password" aria-label="confirm-pass" required>
                </div>
                <div class="col-12 mb-2">
                    <label for="reffer">Referrel Code</label>
                    <input type="text" name="reffer" id="reffer" class="form-control" placeholder="Referrel Code" aria-label="refrence">
                </div>
                <div class="col-12 mb-2">
                    <input id="agree" name="agree" class="form-check-input" type="checkbox" required="required">
                    <label class="form-check-label text-2" for="agree">I agree to the <a href="#">Terms & Conditions</a> and <a href="#">Privacy Policy</a>.</label>
                </div>
                <div class="col-12 text-center mb-2 ">
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary" type="submit">Sign Up</button>

                    </div>
                </div>
                <div class="col-12 text-center">Already have an account? <a href="login.php"> Login now</a></div>
            </div>

        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>

</html>