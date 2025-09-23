<!doctype html>
<html lang="en">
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
<?php include_once ("../common/application-top.php");?>
<body>
    <div class="form-main">
        <form action="login_action.php" method="post">
            <div class="row ">
                <h2 class="text-center pb-2">Login Now</h2>
                  <?php if (isset($_SESSION['login_errors'])) { ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($_SESSION['login_errors'] as $error): ?>
                                <li>
                                    <?= htmlspecialchars($error) ?>
                                </li>
                            <?php endforeach; unset($_SESSION['login_errors']);?>
                        </ul>
                    </div>
                <?php } ?>
                <?php if (isset($_SESSION['login_success'])) { ?>
                    <div class="alert alert-success">
                        <ul class="mb-0">
                            <?php $success = $_SESSION['login_success'];  ?>
                                <li>
                                    <?= htmlspecialchars($success) ?>
                                </li>
                        </ul>
                    </div>
                <?php }unset($_SESSION['login_success']); ?>
                <div class="col-12 pt-2 pb-2">
                    <label for="userid">User ID/Email* </label>
                    <input type="text" name="userid" id="userid" class="form-control" placeholder="UserId Or Email" aria-label="userid">
                </div>
                <div class="col-12">
                    <label for="password">Password*</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Password" aria-label="pass">
                </div>
                <div class="col-12 text-center mt-2 h-10">
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary" type="submit">Login</button>

                    </div>
                </div>
                <div class="col-12 text-center">Don't have account? <a href="signup.php"> Signup now</a></div>
            </div>

        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>

</html>