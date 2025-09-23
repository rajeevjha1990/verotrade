 <?php include_once("../includes/header.php"); ?>
 <?php include_once("../common/application-top.php"); ?>
 <?php if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
               
        echo "invaid Request";

    exit();
    }
    ?>
 <?php if ($_SERVER["REQUEST_METHOD"] == "POST" &&  isset($_POST['amount']) && isset($_POST['final-value'])) {
        function clean_input($data)
        {
            return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
        }
        $USD     = clean_input($_POST['amount'] ?? '');
        $INR   = clean_input($_POST['final-value'] ?? '');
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

     .header {
    background-color: #000;
    border-top-left-radius: 20px;
    border-top-right-radius: 20px;
    padding: 20px 10px;
    text-align: center;
  }

  .header h3 {
    margin: 0;
    font-size: 1.5rem;
  }

  .alert-success {
    background-color: rgba(124, 126, 121, 0.83);
    border: 1px solid goldenrod;
    color: whitesmoke;
    padding: 15px;
    border-radius: 8px;
    font-weight: 500;
    margin-top: 20px;
  }

  .form-label {
    font-weight: bold;
    margin-top: 15px;
    display: block;
    color: #fff;
  }

  .form--control {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid goldenrod;
    background: rgba(255, 255, 255, 0.1);
    color: #fff;
  }

  .form--control::file-selector-button {
    padding: 8px 14px;
    border: none;
    background: goldenrod;
    color: #fff;
    border-radius: 4px;
    cursor: pointer;
    margin-right: 10px;
  }

  .form--control::file-selector-button:hover {
    background-color: gold;
  }

  .text--base {
    color: #c2c80fff;
    font-size: 0.9rem;
  }

  .bank-details {
    font-size: 1.1rem;
    margin: 20px 0;
    line-height: 1.7;
    color: #f1f1f1;
  }

  .btn--base {
    background-color: goldenrod;
    border: none;
    color: #fff;
    padding: 14px;
    font-size: 16px;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    width: 100%;
    margin-top: 20px;
  }

  .btn--base:hover {
    background-color: gold;
  }

  hr {
    border: 0;
    border-top: 1px solid #ddd;
    margin: 20px 0;
  }
 </style>
<div class="container">
  <div class="header">
    <h3><i class="fa-solid fa-money-bill-transfer" style="color: #FFD43B;"></i>
      <strong>Confirm Withdrawal</strong>
    </h3>
  </div>

  <hr>

  <form action="../action/withdraw_action.php" method="post" enctype="multipart/form-data">

    <div class="alert alert-success">
      <p class="mb-0 " style="text-align: center;">
        <i class="las la-info-circle"></i> You are requesting <b style="color:darkred;">$<?= $USD ?> USD</b> to withdraw.
        To Recive  <b style="color: darkgreen;">₹<?= $INR ?> INR</b> .
      </p>
    </div>
      <p><strong>Please fill the account details to withdraw your amount:</strong></p> 
<input type="text" class="hidden" id="usd" name="usd" value="<?= $USD ?>">
<input type="text" class="hidden" id="inr" name="inr" value="<?= $INR ?>">
    <label for="acname" class="form-label">Account Name :</label>
   <input class="form--control" type="text" name="acname" id="acname" placeholder="Enter account name" required>
   <label for="ifsc" class="form-label">IFSC Code :</label>
   <input class="form--control" type="text" name="ifsc" id="ifsc" placeholder="Enter ifsc code" required>
   <label for="acno" class="form-label">Account Number :</label>
   <input class="form--control" type="text" name="acno" id="acno" placeholder="Enter account number" required>
   <label for="cacno" class="form-label">Confirm Account Number :</label>
   <input class="form--control" type="text" name="cacno" id="cacno" placeholder="Enter confirm account number" required>
    <button type="submit" class="btn--base">Confirm Withdrawal</button>
  </form>
</div>

<?php include_once("../includes/footer.php"); ?>