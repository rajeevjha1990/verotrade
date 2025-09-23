 <?php include_once("../includes/header.php");

  $reference_code = $userData['ref_code'];

  // Safety check
  if (!empty($reference_code)) {

    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'];
    $server_address = rtrim($protocol . $host) . '/';

    $referral_url = $server_address . "/user/pages/signup.php?ref=" . urlencode($reference_code);

    // Step 2: Compose WhatsApp message
    $message = "Hey! Join Veron trading platform and get exclusive profit. Use my referral link to register now: $referral_url";
    $encoded_message = urlencode($message);

    // Step 4: Generate WhatsApp link
    $whatsapp_link = "https://wa.me/?text=" . $encoded_message;
    // Step 3: WhatsApp share link
    $whatsapp_share_link = "https://wa.me/?text=" . $encoded_message;
  }
  ?>
 <style>
   .container {
     margin-top: 10vh;
     padding: 20px;
     min-height: 120px;

     background: rgba(202, 196, 196, 0.39);
     color: white;
     backdrop-filter: blur(10px);
     /* blur background */
     -webkit-backdrop-filter: blur(10px);

     font-size: 1.2em;
     border-radius: 20px;
     width: 60%;
     box-shadow: 0 0 20px rgba(255, 204, 0, 0.3);
   }

   @media (max-width: 780px) {
     .container {
       width: 95%;
     }
   }
 </style>
 <div class="container">
   <div style="background-color: #000;border-top-left-radius:20px;border-top-right-radius:20px;height:fit-content;align-self:center">
     <h3 class="text-center mb-3 p-2 p-2 pt-3 pb-3"><i class="fa-solid fa-share-from-square" style="color: #FFD43B;"></i>
       <strong>Referral Share</strong>
     </h3>
   </div>
   <hr>
   <div class="row clearfix mt-3">
     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
       <div class="row">
         <div class="col-md-6 mb-3 text-center">
           <a href="javascript:void()" target="_self" class="btn btn-success">
             <i class="fas fa-code"></i> Referral Code : <span class="maks"> <?php echo $userData['ref_code']; ?></span></a>
         </div>
         <?php if (!empty($reference_code)) { ?>
           <div class="col-md-6 mb-3 text-center">
             <a href="<?= $whatsapp_share_link ?>" target="_blank" class="btn btn-success">
               <i class="fab fa-whatsapp"></i> Share Referral Link on WhatsApp
             </a>
           </div>
         <?php } else { ?>
           <p><strong>Referral link unavailable.</strong></p>
         <?php } ?>
       </div>
     </div>
   </div>
   <hr>
   <div style="background-color: #000;border-bottom-left-radius:20px;border-bottom-right-radius:20px;height:fit-content;align-self:center">
    <a href="
    reffer-history.php
    ">
   <h3 class="text-center  mt-3 p-2 p-2 pt-3 pb-3"><i class="fa-solid fa-clock-rotate-left" style="color: #FFD43B;"></i>
       <strong>Referred User History</strong>
     </h3></a>
   </div>
 </div>
 <?php include_once("../includes/footer.php"); ?>