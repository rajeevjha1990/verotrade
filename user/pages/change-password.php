 <?php include_once("../includes/header.php"); ?>
 <style>
   .profile-card {
     margin-top: 40px;
      padding: 20px;
      min-height: 120px;      
      background: rgba(202, 196, 196, 0.39); 
      color: white;
      backdrop-filter: blur(10px); /* blur background */
      -webkit-backdrop-filter: blur(10px);      
      font-size: 1.2em;
     border-radius: 20px;
     width: 60%;     
     box-shadow: 0 0 20px rgba(255, 204, 0, 0.3);
   }
@media (max-width: 780px) {
.profile-card {
 width: 98%;
}
}
   .profile-card h3 {
    color: goldenrod;
     font-weight: 700;
     font-size:x-large;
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
   .input-group-text {
     background: #1c1c1c;
     border: 1px solid #444;
     color: #aaa;
   }

   .profile {
     display: flex;
     justify-content: center;
     align-items: center;
   }
   .readonly {
    color: gray;
   }
   .readonly:focus {
    color: gray;
   }
 </style>
 <div class="profile">


   <div class="profile-card position-relative">
<div style="background-color: #000;border-top-left-radius:20px;border-top-right-radius:20px;height:fit-content;align-self:center">    <h3 class="text-center mb-3 p-2 pt-3 pb-3"><i class="fa-solid fa-key" style="color: #FFD43B;"></i> Change Password</h3> </div>

     <hr>
 <?php if (isset($_SESSION['error'])) { ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">                            
                                <li>
                                    <?= htmlspecialchars($_SESSION['error']) ?>
                                </li>
                            <?php  unset($_SESSION['error']);?>
                        </ul>
                    </div>
                <?php } ?>
                <?php if (isset($_SESSION['success'])) { ?>
                    <div class="alert alert-success">
                        <ul class="mb-0">
                                <?php $success = $_SESSION['success'];  ?>
                                <li>
                                    <?= htmlspecialchars($success) ?>
                                </li>
                        </ul>
                    </div>
                <?php }unset($_SESSION['success']); ?>
     <form action="../action/change_password_action.php" method="post">

       <!-- Password with Eye -->
        <div class="mb-3">
        <label  for="existingPassword" class="form-label">Old Password</label>
        <div   class="input-group">
          <input name="existingPassword"type="password" class="form-control" id="existingPassword" placeholder="Enter your password" required>
          <span class="input-group-text"><i class="fas fa-eye togglePassword"  style="cursor: pointer;color: #FFD43B;"></i></span>
        </div>
      </div>
      <div class="mb-3">
        <label  for="newPassword" class="form-label">New Password</label>
        <div   class="input-group">
          <input name="newPassword"type="password" class="form-control" id="newPassword" placeholder="Enter your password" required>
          <span class="input-group-text"><i class="fas fa-eye togglePassword" style="cursor: pointer;color: #FFD43B;"></i></span>
        </div>
      </div>
      <div class="mb-3">
        <label  for="confirmPassword" class="form-label">Confirm Password</label>
        <div   class="input-group">
          <input name="confirmPassword"type="password" class="form-control" id="confirmPassword" placeholder="Enter your password" required>
          <span class="input-group-text"><i class="fas fa-eye togglePassword"  style="cursor: pointer;color: #FFD43B;"></i></span>
        </div>
      </div> 
       <!-- Login Button -->
       <button type="submit" class="btn btn-gold w-100">Change Password</button>
     </form>
   </div>
 </div>
  <?php include_once("../includes/footer.php"); ?>
<script> 

    $(document).on('click', '.togglePassword', function () {
    const $icon = $(this); 
    const $input = $icon.closest('.input-group').find('input'); 
    const type = $input.attr('type') === 'password' ? 'text' : 'password';
    $input.attr('type', type);
    $icon.toggleClass('fa-eye fa-eye-slash');
});

  </script>
