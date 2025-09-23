<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gold Login</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome for icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <style>
    body {
      background:url("../assets/images/67502395c6e191733305237.png") no-repeat center center/cover;
      display: flex;
      justify-content: left;
      align-items: center;
      height: 100vh;
      margin-left:100px;
    }
    .login-card {
      background: #111;
      color: #fff;
      padding: 30px;
      border-radius: 20px;
      max-width: 400px;
      width: 100%;
      box-shadow: 0 0 20px rgba(255, 204, 0, 0.3);
    }
    .login-card h3 {
      font-weight: 700;
    }
    .form-control {
      background: #1c1c1c;
      border: 1px solid #444;
      color: #fff;
    }
    .form-control:focus {
      background: #1c1c1c;
      color: #fff;
      border-color: #ffcc00;
      box-shadow: none;
    }
    .btn-gold {
      background: linear-gradient(to right, #f6c800, #f1a900);
      border: none;
      color: #000;
      font-weight: 600;
    }
    .btn-gold:hover {
      background: linear-gradient(to right, #f1a900, #f6c800);
    }
    .close-btn {
      position: absolute;
      right: 20px;
      top: 15px;
      color: #fff;
      font-size: 20px;
      cursor: pointer;
    }
    .login-footer {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }
    .login-footer a {
      color: #ffcc00;
      text-decoration: none;
    }
    .input-group-text {
      background: #1c1c1c;
      border: 1px solid #444;
      color: #aaa;
    }
    @media (max-width: 780px) {
 body {
      justify-content:center;
      align-items: center;
      height: 100vh;
      margin-left:0px;
    }
}
  </style>
</head>
<?php include_once ("../common/application-top.php");?>
<body>

  <div class="login-card position-relative">
    <!-- Close Button -->
    <span class="close-btn"><i class="fas fa-times"></i></span>
    
    <h3>Your Gold, Your Control</h3>
    <p class="text-light">Login to access your account, track your assets, and stay updated on gold market trends</p>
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
    
    <form action="../action/login_action.php" method="post">
      <!-- Username/Email -->
      <div class="mb-3">
        <label for="userid" class="form-label">Email</label>
        <input  type="text"  name="userid" id="userid" class="form-control" placeholder="Enter your username or email" required>
      </div>
      
      <!-- Password with Eye -->
      <div class="mb-3">
        <label  for="password" class="form-label">Password</label>
        <div   class="input-group">
          <input name="password"type="password" class="form-control" id="password" placeholder="Enter your password" required>
          <span class="input-group-text"><i class="fas fa-eye" id="togglePassword" style="cursor: pointer;"></i></span>
        </div>
      </div>

      <!-- Remember + Forgot -->
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <input type="checkbox" id="remember" >
          <label for="remember"> Remember me</label>
        </div>
        <a href="#" class="text-warning">Forgot your password?</a>
      </div>

      <!-- Login Button -->
      <button type="submit" class="btn btn-gold w-100">Login now</button>

      <!-- Footer -->
      <div class="login-footer">
        Don’t have an account? <a href="signup.php">Register now</a>
      </div>
    </form>
  </div>

  <script> 

    $(document).ready(function(){
    // Close button click
    $(".close-btn").on("click", function(){
      window.location.href = "../../index.php"; 
    });

    // Password toggle
    $("#togglePassword").on("click", function(){
      let password = $("#password");
      let type = password.attr("type") === "password" ? "text" : "password";
      password.attr("type", type);
      $(this).toggleClass("fa-eye fa-eye-slash");
    });
  });
  </script>


</body>
</html>
