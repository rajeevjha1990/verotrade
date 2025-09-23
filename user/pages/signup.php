<!DOCTYPE html>
<html lang="en">
    <?php include_once("../common/application-top.php"); 
     $ref = isset($_GET['ref']) ? $_GET['ref'] : '';
    ?>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gold Register</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <style>
    body {
      background:url("../assets/images/67502395c6e191733305237.png") no-repeat center center/cover;
      display: flex;
      justify-content: left;
      align-items: center;
      margin-left:100px;
    }
    .register-card{
        margin-top: 3%;
      background: #111;
      color: #fff;
      padding: 30px;
      border-radius: 20px;
      max-width: 500px;
      width: 100%;
      box-shadow: 0 0 20px rgba(255, 204, 0, 0.3);
    }
    .register-card h3 {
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
    .register-footer {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }
    .register-footer a {
      color: #ffcc00;
      text-decoration: none;
    }
    .input-group-text {
      background: #1c1c1c;
      border: 1px solid #444;
      color: #aaa;
    }
    .terms {
      font-size: 13px;
    }
    .terms a {
      color: #ffcc00;
      text-decoration: none;
    }
       @media (max-width: 780px) {
 body {
      justify-content:center;
      align-items: center;
      margin-left:0px;
    }
}
  </style>
</head>
<body>

  <div class="register-card position-relative">
    <!-- Close Button -->
    <span class="close-btn"><i class="fas fa-times"></i></span>
    
    <h3>Your Gold, Your Control</h3>
    <p class="">Register to access your account, track your assets, and stay updated on gold market trends</p>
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
    <form action="../action/signup_action.php" method="post">
      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="first" class="form-label">First Name</label>
          <input name="first" id="first" type="text" class="form-control" placeholder="First Name" required>
        </div>
        <div class="col-md-6 mb-3">
          <label for="last" class="form-label">Last Name</label>
          <input name="last" id="last"  type="text" class="form-control" placeholder="Last Name">
        </div>
      </div>
      
      <div class="mb-3">
        <label for="email" class="form-label">E-Mail Address</label>
        <input name="email" id="email" type="email" class="form-control" placeholder="Enter your email" required>
      </div>
      
      <div class="row">
        <div class="col-md-6 mb-3">
          <label  for="password" class="form-label">Password</label>
          <div class="input-group">
            <input name="password" id="password" type="password" class="form-control" id="password" placeholder="Enter password" required>
            <span class="input-group-text"><i class="fas fa-eye" id="togglePassword" style="cursor: pointer;"></i></span>
          </div>
        </div>
        <div class="col-md-6 mb-3">
          <label for="conpassword" class="form-label" >Confirm Password</label>
          <div class="input-group">
            <input name="conpassword" id="conpassword" type="password" class="form-control" placeholder="Confirm password" required>
            <span class="input-group-text"><i class="fas fa-eye" id="toggleConfirmPassword" style="cursor: pointer;"></i></span>
          </div>
          
      </div>
      <div class="col-md-12 mb-3">
                    <label for="reffer">Referrel Code</label>
                    <input type="text" name="reffer" id="reffer" class="form-control" placeholder="Referrel Code" aria-label="refrence" value="<?= $ref ?>">
                </div>
        </div>

      <!-- Terms Checkbox -->
      <div class="mb-3 form-check terms">
        <input type="checkbox" class="form-check-input"id="agree" name="agree" required>
        <label for="agree" class="form-check-label">
          I agree with <a href="#">Privacy Policy</a>, <a href="#">Terms of Service</a>, 
          <a href="#">Cancellation and Non-Refundable Policy</a>, <a href="#">Online Virtual Gold Trade Policy</a>
        </label>
      </div>

      <!-- Register Button -->
      <button type="submit" class="btn btn-gold w-100">Register</button>

      <!-- Footer -->
      <div class="register-footer">
        Already have an account? <a href="login.php">Login now</a>
      </div>
    </form>
  </div>

  <script>
    $(document).ready(function(){
      // Close Button Redirect
      $(".close-btn").on("click", function(){
        window.location.href = "../../index.php"; 
      });

      // Password Toggle
      $("#togglePassword").on("click", function(){
        let input = $("#password");
        let type = input.attr("type") === "password" ? "text" : "password";
        input.attr("type", type);
        $(this).toggleClass("fa-eye fa-eye-slash");
      });

      // Confirm Password Toggle
      $("#toggleConfirmPassword").on("click", function(){
        let input = $("#conpassword");
        let type = input.attr("type") === "password" ? "text" : "password";
        input.attr("type", type);
        $(this).toggleClass("fa-eye fa-eye-slash");
      });
    });
  </script>

</body>
</html>
