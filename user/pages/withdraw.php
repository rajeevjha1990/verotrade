 <?php include_once("../includes/header.php"); ?>
 <?php include_once("../common/application-top.php"); ?>
<?php 
$fetch = $dbcon->fetchSingle("`currencyconvertorwithdrawal`", "`cw_currency`='USD'");
$balance = $userData['balance'];
$sql = "SELECT SUM(paid_usd) as total FROM withdraw_request WHERE status=0";
$result =  $dbcon->executeQuery($sql);
$totalreq = $result->fetch_assoc();
$maxbalance = (($balance*50)/100)-$totalreq['total'];

if($totalreq['total']>0 && $maxbalance == 0 ){
 $_SESSION['errors'] = "You can create new request after previous status updation";
}elseif($balance==0 || (($balance*50)/100)== 0){
 $_SESSION['errors'] = "You have no enough amount to withdraw";
}

if($balance == 0){
            $minbalance = 0.00;
             $maxbalance = 0.00;
           }
elseif(($balance) < ($fetch['cw_minimum']) || (($fetch['cw_minimum']) > ($maxbalance))){
 $minbalance = 0.00;
             $maxbalance = 0.00;
}else{
            $minbalance = $fetch['cw_minimum'];
             $maxbalance = ($balance*50)/100;
           } 
                          
           ?>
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
   .alert{
    text-align: center;
   }
 </style>

 <?php $fetchdata = $dbcon->fetchSingle("`currencyconvertorwithdrawal`", "`cw_currency`='USD'");  ?>

 <div class="container">
  <div style="background-color: #000;border-top-left-radius:20px;border-top-right-radius:20px;height:fit-content;align-self:center">
     <h3 class="text-center mb-3 p-2 p-2 pt-3 pb-3"><i class="fa-solid fa-money-bill-transfer" style="color: #FFD43B;"></i>
       <strong>Withdraw</strong>
     </h3>
   </div>
   <hr>
    <?php if (isset($_SESSION['errors'])) { ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                                <li>
                                    <?= htmlspecialchars($_SESSION['errors']) ?>
                                </li>
                            <?php unset($_SESSION['errors']);?>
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

     <form action="withdraw-confirm.php" method="post">
       <div class="deposit-info">
         <div class="deposit-info__title">
           <p class="text mb-0">Amount</p>
         </div>
         <div class="deposit-info__input">
           <div class="deposit-info__input-group input-group">
             <span class="deposit-info__input-group-text px-3"><i class="fa-solid fa-dollar-sign" style="color: #FFD43B;"></i></span>
             <input type="number" class="form-control form--control amount" name="amount" id="amount" placeholder="00.00" min="<?= $fetch['cw_minimum'] ?>" max="<?= $maxbalance ?>" value="" autocomplete="off" required>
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
          
           <p class="text"><span class="gateway-limit"><?php  echo  number_format($minbalance, 2);   ?> - <?php            echo  number_format($maxbalance, 2); ?> </span>
           </p>
         </div>
       </div>
       <?php if ($fetchdata['cw_charge_type'] === 'fixed') {
          $charge = $fetchdata['cw_fixed_charge'];
        } elseif ($fetchdata['cw_charge_type'] === 'precent') {
          $charge = $fetchdata['cw_percent_charge'] . "%";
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
       <p class="text">1 <?= $fetchdata['cw_currency'] ?> = <?= $fetchdata['cw_rate'] ?> INR</p>
     </div>
   </div>
   <input type="hidden" id="chargeAmount" value="<?= $fetchdata['cw_rate'] ?>">
   <input type="hidden" id="processing-fee" value=" <?= $charge;  ?>">
   <input type="text" class="hidden" id="final-value" name="final-value" value="">
   <div class="deposit-info conversion-currency  total-amount pt-2">
     <div class="deposit-info__title">
       <p class="text">
         <span class="gateway-currency">Receivable Amonut In INR</span>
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
     Confirm Withdrawal </button>
   <div class="info-text pt-3">
     <p class="text">Safely withdraw your funds using our highly secure process and various withdrawal method</p>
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
       let inrAmount = ((usdInput * rate) - charge).toFixed(2);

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