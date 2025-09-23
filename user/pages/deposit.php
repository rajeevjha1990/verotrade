 <?php include_once("../includes/header.php"); ?>
 <?php include_once("../common/application-top.php"); ?>

 <style>
   .container {
     margin-top: 10vh;
     padding: 20px;
     min-height: 120px;

     background: rgba(70, 69, 69, 0.65);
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

   .payment-system-list {
     background-color: #1b1a1a6c;
     border-radius: 10px;
     box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
     max-width: 480px;
     margin: 0 auto;
     padding: 24px;
     box-sizing: border-box;
   }

   .deposit-info {
     margin-bottom: 16px;
   }

   .deposit-info__title p {
     font-weight: 600;
     color: #c6c6bfff;
     margin-bottom: 8px;
   }

   .deposit-info__input {
     font-size: 16px;
     color: #ffffffff;
   }

   .deposit-info__input-group {
     display: flex;
     align-items: center;
     border: 1px solid goldenrod;
     border-radius: 6px;
     overflow: hidden;
   }

   .deposit-info__input-group-text {
     background-color: #0f0e0eff;
     border: none;
     padding: 10px 16px;
     font-size: 16px;
     color: #f5f0f0ff;
   }

   .form-control.form--control.amount {
     background-color: #3c3b3bff;
     border: 1px solid goldenrod;
     outline: none;
     padding: 10px;
     flex: 1;
     font-size: 16px;
     color: #f5f0f0ff;
   }

   hr {
     border-top: 1px solid #eee;
     margin: 24px 0;
   }

   .total-amount p,
   .gateway-conversion p,
   .conversion-currency p {
     font-weight: 600;
     font-size: 16px;
   }

   .crypto-message {
     font-size: 14px;
     color: #888;
     background-color: #f8f9fa;
     padding: 10px 12px;
     border-left: 4px solid #ffc107;
     border-radius: 6px;
   }

   .btn--base {
     background-color: goldenrod;
     border: none;
     color: #fff;
     padding: 12px;
     font-size: 16px;
     border-radius: 6px;
     cursor: pointer;
     transition: background-color 0.3s ease;
   }

   .btn--base:hover {
     background-color: gold;
   }

   .btn--base:disabled {
     background-color: #ccc;
     cursor: not-allowed;
   }

   .info-text p {
     font-size: 13px;
     color: #c9c8c8ff;
     margin-top: 16px;
     text-align: center;
   }

   /* Tooltip Icon */
   .proccessing-fee-info {
     color: #999;
     cursor: pointer;
     margin-left: 6px;
   }
    .deposit-info__title p{
      font-size: 15px;
     }
     .deposit-info__input p {
       font-size: 20px;
     }

   /* Responsive */
   @media (max-width: 500px) {
     .payment-system-list {
       padding: 16px;
     }

     .deposit-info__title p{
      font-size: 14px;
     }
     .deposit-info__input p {
       font-size: 18px;
     }

     .btn--base {
       font-size: 15px;
     }
   }

   select#chargeType {
     background-color: #3c3b3bff;
     border: 1px solid goldenrod;
     color: #f5f0f0ff;
     padding: 10px;
     font-size: 16px;
     border-radius: 6px;
     width: 100%;
     appearance: none;
     /* Removes default arrow for better custom styling */
     -webkit-appearance: none;
     -moz-appearance: none;
     cursor: pointer;
   }

   select#chargeType:focus {
     outline: none;
     border-color: gold;
     box-shadow: 0 0 5px rgba(218, 165, 32, 0.7);
   }

   select#chargeType option {
     background-color: #3c3b3bff;
     color: #f5f0f0ff;
   }

   .custom-select-wrapper {
     position: relative;
   }

   .custom-select-wrapper::after {
     content: '\25BC';
     /* Downward triangle */
     position: absolute;
     top: 50%;
     right: 12px;
     transform: translateY(-50%);
     pointer-events: none;
     color: #f5f0f0ff;
     font-size: 14px;
   }
 </style>

 <?php $fetchdata = $dbcon->fetchSingle("`currencyconvertordeposite`", "`cv_currency`='USD'");  ?>

 <div class="container">
  <div style="background-color: #000;border-top-left-radius:20px;border-top-right-radius:20px;height:fit-content;align-self:center">
     <h3 class="text-center mb-3 p-2 p-2 pt-3 pb-3"><i class="fa-solid fa-money-bill-transfer" style="color: #FFD43B;"></i>
       <strong>Deposite</strong>
     </h3>
   </div>
   <hr>
    <?php if (isset($_SESSION['errors'])) { ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($_SESSION['errors'] as $error): ?>
                                <li>
                                    <?= htmlspecialchars($error) ?>
                                </li>
                            <?php endforeach; unset($_SESSION['errors']);?>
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
   <div class="row">

     <form action="deposit-confirm.php" method="post">
       <div class="deposit-info">
         <div class="deposit-info__title">
           <p class="text mb-0">Amount</p>
         </div>
         <div class="deposit-info__input">
           <div class="deposit-info__input-group input-group">
             <span class="deposit-info__input-group-text px-3"><i class="fa-solid fa-dollar-sign" style="color: #FFD43B;"></i></span>
             <input type="number" class="form-control form--control amount" name="amount" id="amount" placeholder="00.00" min="<?= $fetchdata['cv_minimum'] ?>" max="<?= $fetchdata['cv_maximum'] ?>" value="" autocomplete="off" required>
             <span class="deposit-info__input-group-text px-3">USD</span>
           </div>
         </div>
       </div>
       <hr>
       <div class="deposit-info">
         <div class="deposit-info__title">
           <p class="text has-icon"> Limit <span></span>
           </p>
         </div>
         <div class="deposit-info__input">
           <p class="text"><span class="gateway-limit"><?= $fetchdata['cv_minimum'] ?> - <?= $fetchdata['cv_maximum'] ?> </span>
           </p>
         </div>
       </div>
       <?php if ($fetchdata['cv_charge_type'] === 'fixed') {
          $charge = $fetchdata['cv_fixed_charge'];
        } elseif ($fetchdata['cv_charge_type'] === 'precent') {
          $charge = $fetchdata['cv_percent_charge'] . "%";
        } else {
          $charge = "0.00";
        } ?>

       <div class="deposit-info__title">
         <p class="text has-icon">Processing Charge <span data-bs-toggle="tooltip" title="Processing charge for payment gateways" class="proccessing-fee-info"><i class="las la-info-circle"></i> </span>
         </p>
       </div>
       <div class="deposit-info__input">

         <p class="text"><span class="processing-fee"><?= $charge; ?></span>

           USD
         </p>
       </div>
   </div>

   <div class="deposit-info total-amount pt-3">
     <div class="deposit-info__title">
       <p class="text">Total</p>
     </div>
     <div class="deposit-info__input total">
       <p class="text"><span class="final-amount">0.00</span>
         USD</p>
     </div>
   </div>

   <div class="deposit-info gateway-conversion total-amount pt-2">
     <div class="deposit-info__title">
       <p class="text">Conversion </p>
     </div>
     <div class="deposit-info__input">
       <p class="text">1 <?= $fetchdata['cv_currency'] ?> = <?= $fetchdata['cv_rate'] ?> INR</p>
     </div>
   </div>
   <input type="hidden" id="chargeAmount" value="<?= $fetchdata['cv_rate'] ?>">
   <input type="hidden" id="processing-fee" value=" <?= $charge;  ?>">
   <input type="text" class="hidden" id="final-value" name="final-value" value="">
   <div class="deposit-info conversion-currency  total-amount pt-2">
     <div class="deposit-info__title">
       <p class="text">
         <span class="gateway-currency">Payable Amonut In INR</span>
       </p>
     </div>
     <div class="deposit-info__input total-inr">
       <p class="text">
         <span class="in-currency">0.00 INR</span>
       </p>

     </div>
   </div>

   <div class="d-none crypto-message mb-3">
     Conversion with <span class="gateway-currency"></span> and final value will Show on next step </div>
   <button type="submit" class="btn btn--base w-100">
     Confirm Deposit </button>
   <div class="info-text pt-3">
     <p class="text">Ensuring your funds grow safely through our secure deposit process with world-class payment options.</p>
   </div>
   </form>
 </div>
 </div>
 </div>
 </div>

 </div>
 <?php include_once("../includes/footer.php"); ?>
 <script>
   $(document).ready(function() {
     $("#amount").on('change keyup paste', function() {
       let chargeVal = $("#processing-fee").val();
       let usdInput = parseFloat($("#amount").val()) || 0;
       let rate = parseFloat($('#chargeAmount').val()) || 0;
       let charge = 0;

       if (typeof chargeVal === 'string' && chargeVal.includes('%')) {
         let percent = parseFloat(chargeVal.replace('%', '')) || 0;
         charge = ((usdInput * percent) / 100)*rate;
       } else {
         charge = parseFloat(chargeVal) || 0;
       }
       let usdAmount = usdInput.toFixed(2);
       let inrAmount = ((usdInput * rate) + charge).toFixed(2);

       if ($("#amount").val() === '') {
         inrAmount = "0.00";
       }
$("#final-value").val(inrAmount);
       let usd = `<p class='text'><span class='final-amount'>${usdAmount}</span> USD</p>`;
       let inr = `<p class='text'><span class='final-amount'>${inrAmount}</span> INR</p>`;
      

       $(".total").html(usd);
       $(".total-inr").html(inr);
     });
   });
 </script>