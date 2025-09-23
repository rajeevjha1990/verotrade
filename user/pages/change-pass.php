<?php include_once("../common/application-top.php");
$email = $_GET['email'] ?? '';
if (empty($email)) {
    http_response_code(405);
    echo "Invalid request.";
    exit;
}
?>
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
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: url("../assets/images/67502395c6e191733305237.png") no-repeat center center/cover;
            display: flex;
            justify-content: left;
            align-items: center;
            height: 100vh;
            padding-left: 100px;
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
                justify-content: center;
                align-items: center;
                height: 100vh;
                padding-left: 0px;
            }
        }
    </style>
</head>
<body>
    <div class="login-card position-relative">
        <!-- Close Button -->
        <span class="close-btn"><i class="fas fa-times"></i></span>
        <h3>Create New Password</h3>
        <?php if (isset($_SESSION['error'])) { ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <li>
                        <?= htmlspecialchars($_SESSION['error']) ?>
                    </li>
                    <?php unset($_SESSION['error']); ?>
                </ul>
            </div>
        <?php } ?>
        <?php if (isset($_SESSION['success'])) { ?>
            <div class="alert alert-success">
                <ul class="mb-0">

                    <li>
                        <?= htmlspecialchars($_SESSION['success']) ?>
                    </li>
                </ul>
            </div>
        <?php }
        unset($_SESSION['success']); ?>
        <form action="../action/change_pass.php" method="post">
            <div class="mb-3">
                <label for="newPassword" class="form-label">New Password</label>
                <div class="input-group">
                    <input name="newPassword" type="password" class="form-control" id="newPassword" placeholder="Enter your password" required>
                    <span class="input-group-text"><i class="fas fa-eye togglePassword" style="cursor: pointer;color: #FFD43B;"></i></span>
                </div>
            </div>
            <div class="mb-3">
                <label for="confirmPassword" class="form-label">Confirm Password</label>
                <div class="input-group">
                    <input name="confirmPassword" type="password" class="form-control" id="confirmPassword" placeholder="Enter your password" required>
                    <span class="input-group-text"><i class="fas fa-eye togglePassword" style="cursor: pointer;color: #FFD43B;"></i></span>
                </div>
            </div>
            <input name="email" id="email" type="text" class="hidden" value="<?= $email ?>">
            <!-- Login Button -->
            <button type="submit" class="btn btn-gold w-100">Change Password</button>
        </form>
    </div>

    <script>
        $(document).ready(function() {
            // Close button click
            $(".close-btn").on("click", function() {
                window.location.href = "login.php";
            });


            $(document).on('click', '.togglePassword', function() {
                const $icon = $(this);
                const $input = $icon.closest('.input-group').find('input');
                const type = $input.attr('type') === 'password' ? 'text' : 'password';
                $input.attr('type', type);
                $icon.toggleClass('fa-eye fa-eye-slash');
            });
        });
    </script>
</body>
</html>