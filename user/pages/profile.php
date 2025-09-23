 <?php include_once("../includes/header.php"); ?>
 <style>
   .profile-card {
     margin-top: 10px;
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

<div style="background-color: #000;border-top-left-radius:20px;border-top-right-radius:20px;height:fit-content;align-self:center">  <h3 class="text-center mb-3 p-2 p-2 pt-3 pb-3"><i class="fa-solid fa-circle-user" style="color: #FFD43B;"></i> <?= $userData['username'] ?> Profile</h3> </div>
    
     <hr>
 <?php if (isset($_SESSION['profile_errors'])) { ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($_SESSION['profile_errors'] as $error): ?>
                                <li>
                                    <?= htmlspecialchars($error) ?>
                                </li>
                            <?php endforeach; unset($_SESSION['profile_errors']);?>
                        </ul>
                    </div>
                <?php } ?>
                <?php if (isset($_SESSION['profile_success'])) { ?>
                    <div class="alert alert-success">
                        <ul class="mb-0">
                            <?php $success = $_SESSION['profile_success'];  ?>
                                <li>
                                    <?= htmlspecialchars($success) ?>
                                </li>
                        </ul>
                    </div>
                <?php }unset($_SESSION['profile_success']); ?>
     <form action="../action/profile_action.php" method="post">
       <!-- Username/Email -->
       <div class="row mt-3">
         <div class="col-md-6 mb-3">
           <label for="first" class="form-label">First Name</label>
           <input name="first" id="first" type="text" class="form-control" placeholder="First Name" value="<?= $userData['first_name'] ?>" required>
         </div>
         <div class="col-md-6 mb-3">
           <label for="last" class="form-label">Last Name</label>
           <input name="last" id="last" type="text" class="form-control" placeholder="Last Name" value="<?= $userData['last_name']?:"" ?>">
         </div>
       </div>

       <!-- Password with Eye -->
       <div class="mb-3">
         <label for="email" class="form-label">E-Mail Address</label>
         <div class="input-group">
           <input name="email" id="email" type="email" class="form-control readonly" placeholder="Enter your email" readonly value="<?= $userData['email']?:"" ?>">
           <span class="input-group-text"><i class="fa-solid fa-envelope" style="color: #FFD43B;"></i></span>
         </div>
       </div>
        <div class="row">
           <div class="col-md-6 mb-3">
           <label for="userid" class="form-label">User ID</label>
           <div class="input-group">
            <input name="userid" id="userid" type="text" class="form-control readonly" placeholder="Enter your state" value="<?= $userData['userid']?:"" ?>" readonly>
           <span class="input-group-text"><i class="fa-regular fa-id-badge" style="color: #FFD43B;"></i></span>
         </div>          
         </div>
        <div class="col-md-6 mb-3">
         <label for="mobile" class="form-label">Mobile No.</label>
         <div class="input-group">
           <input name="mobile" id="mobile" type="text" class="form-control" placeholder="Enter your phone no." value="<?= $userData['phone']?:"" ?>">
           <span class="input-group-text"><i class="fa-solid fa-phone" style="color: #FFD43B;"></i></span>
         </div>
       </div>
       </div>
       

       <div class="mb-3">
         <label for="address" class="form-label">Address</label>
         <div class="input-group">
           <input name="address" id="address" type="text" class="form-control" placeholder="Enter your address" value="<?= $userData['address']?:"" ?>" >
           <span class="input-group-text"><i class="fa-solid fa-location-dot" style="color: #FFD43B;"></i></span>
         </div>
       </div>
       <div class="row">
         <div class="col-md-6 mb-3">
           <label for="city" class="form-label">City</label>
           <input name="city" id="city" type="text" class="form-control" placeholder="Enter your city" value="<?= $userData['city']?:"" ?>">
         </div>
         <div class="col-md-6 mb-3">
           <label for="state" class="form-label">State</label>
           <input name="state" id="state" type="text" class="form-control" placeholder="Enter your state" value="<?= $userData['state']?:"" ?>" >
         </div>
       </div>
       <div class="row">
         <div class="col-md-6 mb-3">
           <label for="pincode" class="form-label">Pincode</label>
           <input name="pincode" id="pincode" type="text" class="form-control" placeholder="Enter your pincode" value="<?= $userData['pincode']?:"" ?>">
         </div>
         <div class="col-md-6 mb-3">
           <label for="country" class="form-label">Country</label>
           <input name="country" id="country" type="text" class="form-control" placeholder="Enter your country" value="<?= $userData['country']?:"" ?>">
         </div>
       </div>
       <div class="mb-3">
         <label for="aadhar" class="form-label">Adhar No.</label>
         <div class="input-group">
           <input name="aadhar" id="aadhar" type="text" class="form-control" placeholder="Enter your aadhar no." value="<?= $userData['aadhar']?:"" ?>">
           <span class="input-group-text"><i class="fa-regular fa-id-card" style="color: #FFD43B;"></i></span>
         </div>
       </div>
       <div class="mb-3">
         <label for="pan" class="form-label">Pan No.</label>
         <div class="input-group">
           <input name="pan" id="pan" type="text" class="form-control" placeholder="Enter your pancard no." value="<?= $userData['pancard']?:"" ?>" >
           <span class="input-group-text"><i class="fa-regular fa-id-card" style="color: #FFD43B;"></i></span>
         </div>
       </div>


       <!-- Login Button -->
       <button type="submit" class="btn btn-gold w-100">Update Now</button>


     </form>
   </div>
 </div>

 <?php include_once("../includes/footer.php"); ?>