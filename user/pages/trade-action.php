
<?php  include_once ("../common/application-top.php"); ?>

<?php  include_once("../includes/header.php"); ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data
    $volume = $_POST['volume'];
    $amount = $_POST['amount']; //<!-- current  = buy price -->

    $stoploss = !empty($_POST['stoploss']) ? $_POST['stoploss'] : '';
    $tradeprofit = !empty($_POST['tradeprofit']) ? $_POST['tradeprofit'] : '';
} 
?>

<head>
    
    <title>Payment Modal</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
     <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #1c1b1b;
            color: #f1f1f1;
            padding: 20px;
        }
        .container {
            background-color: #2b2b2b;
            padding: 30px;
            border-radius: 10px;
            max-width: 700px;
            margin: 0 auto;
        }
        .section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
       
        .section div {
            text-align: right;
             font-size: 25px;   

        }
        .payment-method {
            margin-top: 20px;
        }
        .btn {
            width: 50%;              
            margin: 0 auto;           
            display: block;          
            padding: 10px 20px;       
            font-size: 16px;         
            background-color: #fdc537;
            color: #1c1b1b;          
            border: none;             
            border-radius: 5px;       
            text-align: center;      
            cursor: pointer;  

        }
        .btn1 {
            width: 100%;                                 
            padding: 10px 20px;       
            font-size: 16px;         
            background-color: #fdc537;
            color: #1c1b1b;          
            border: none;             
            border-radius: 5px;       
            text-align: center;      
            cursor: pointer;  
        }
        .btn:hover {
            background-color: #c5a113ff;
        }
        .steps {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            margin-bottom: 20px;
        }
        .steps div {
            display: flex;
            align-items: center;
        }
        .steps div::before {
            content: "•";
            font-size: 30px;
            margin-right: 10px;
            color: #f1f1f1;
        }

      
    </style>
</head> 
<div class="container">
    <div class="section">
        <label for="trade_volume">Trade Volume</label>
        <div id="trade_volume"><?php echo htmlspecialchars($volume); ?></div>
    </div>

    <div class="section">
        <label for="xauusd_rate">XAUUSD Rate</label> 
        <div id="xauusd_rate">$ <?php echo htmlspecialchars($amount); ?> USD</div>
    </div>

    <!-- <div class="section">
        <label for="total_amount">Total Amount</label>
        <div id="total_amount"><php 
            $amount = 10*$amount*$volume;
            echo "$ " .number_format($amount, 2) . " USD";
        ?></div>
    </div> -->
    <!-- 
    <div>
        Limit
    $100.00 USD - $1,000.00 USD
    Processing Charge
    0.00 USD
    Total
    344.88 USD
    Conversion 1 USD = 85.00 INR
    </div> -->
       
    <div class="payment-method">
        <form id="form">

            <input type="number" class="hidden" id="size" name="size" value="<?php echo $volume;?>" >
            <input type="number" class="hidden" id="current" name="current" value="<?php echo $amount;?>" >
            <input type="number" class="hidden" id="stoploss" name="stoploss" value="<?php echo $stoploss;?>" >
            <input type="number" class="hidden" id="tradeprofit" name="tradeprofit" value="<?php echo $tradeprofit;?>" >

            <div class="section">
                <label for="total_amount">Total Amount</label>
                <div id="total_amount"><?php 

                    $amount = 10*$amount*$volume;

                    echo "$ " .number_format($amount, 2) . " USD";
                ?></div>

                    <input type="number" class="hidden" id="trade" name="trade" value="<?php echo $amount;?>" >
            </div>

            <div class="section">
                <label for="payment_method">Payment Method</label>
                <div>
                    <?php 
                        $userId = $_SESSION['user_id']; 
                        $fetch = $dbcon->fetchSingle("`user`","`userid` = '{$userId}' ");
                    ?>
                    <input type="hidden"  id="userid" name="userid" value="<?php echo $userId; ?>" >

                    <input type="radio" id="wallet" name="wallet" value="<?php echo $fetch['balance']; ?>" checked>
                    <label for="main_balance">Wallet Balance ( $ <?php echo $fetch['balance']; ?> USD )</label>
                </div>
            </div>
            <button type="submit" class="btn">Proceed to Payment</button>
        </form>

        <!-- <div id="responseMessage" class="alert mt-4 d-none"></div> -->

        <div class="section my-3">
            <a href="../pages/deposit.php" class="btn">Add Wallet</a>
        </div>

        <div class="section">
            <a href ="../pages/trade.php" class="btn">Back</a>
        </div>
    </div>
</div>
     

<!-- ok Modal -->
<div class="modal fade" id="okModal" tabindex="-1" aria-labelledby="okModalLabel" aria-hidden="true" >
    <div class="modal-dialog modal-dialog-centered"> <!-- Centered vertically -->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <h3 class="modal-body text-center fs-4">
                Click to Confirm Your Trade...!
            </h3> 

            <div class="modal-footer" >
                <button type="button" 
                        class="btn d-block mx-auto mt-3"
                        data-bs-dismiss="modal">
                    Keep in Pending
                </button> 
                
                 <button type="button" 
                        id="confirm"
                        class="btn d-block mx-auto mt-3"
                        data-bs-dismiss="modal"
                        onclick="confirmOk()">Confirm
                </button>
            </div>
        </div>
    </div>
</div>


<!-- not ok Modal -->
<div class="modal fade" id="notok" tabindex="-1" aria-labelledby="okModalLabel" aria-hidden="true" >
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center fs-4">
               You have insufficient balance...!
            </div> 

            <div class="modal-footer m-3">
                <a href="../../user/pages/deposit.php"><button href="../pages/deposit.php" type="button" 
                   class="btn1 d-block mx-auto"
                    data-bs-dismiss="modal">
                    Add Wallet
                </button></a>
            </div>
        </div>
    </div>
</div>

<?php   include_once("../includes/footer.php");?>


<script>
    $('#form').submit(function(e) {
        e.preventDefault();
        var userid = $('#userid').val();
        var trade = $('#trade').val();
        var wallet = $('#wallet').val();
        var size = $('#size').val();
        var current = $('#current').val();
        var  stoploss = $('#stoploss').val();
        var tradeprofit = $('#tradeprofit').val();

        $.ajax({
            url: '../action/process.php',
            dataType: 'json',
            type: 'POST',
            data: {
                userid: userid,
                trade:  trade,
                wallet: wallet,
                size: size,
                current:current,
                stoploss:stoploss,
                tradeprofit:tradeprofit
                
            },
            success: function(response) {

                // console.log(response);

                if (response.class === 'ok') {
                    let modalEl = document.getElementById('okModal');
                    let modal = new bootstrap.Modal(modalEl);

                    // Clear previous handlers to avoid duplicates
                    $(modalEl).off('shown.bs.modal');

                    // Wait until modal is fully shown (ARIA-safe)
                    $(modalEl).on('shown.bs.modal', function () {
                        // Insert buttons after modal is fully shown
                        $('.modal-footer').html(`
                            <button type='button'
                                class='btn d-block mx-auto mt-3'
                                data-bs-dismiss='modal'
                            >
                                Keep in Pending
                            </button>
                            <button type='button' 
                                id='confirm'
                                class='btn d-block mx-auto mt-3'
                                data-trade='${response.trade}'
                                data-size='${response.size}'
                                data-wallet='${response.wallet}'
                                data-current='${response.current}'
                                data-stoploss='${response.stoploss}'
                                data-tradeprofit='${response.tradeprofit}'
                            >
                                Confirm
                            </button>
                        `);                       
                    });
                     $('#okModal').show();
                     modal.show();

               
                }
                if (response.class === 'not') {
                    var modal = new bootstrap.Modal(document.getElementById('notok'));
                    modal.show();
                }
            }
        });
    });



    $(document).on('click', '#confirm', function () {
        var trade   = $(this).data('trade');
        var size    = $(this).data('size');
        var wallet  = $(this).data('wallet');
        var current = $(this).data('current');
        var stoploss = $(this).data('stoploss');
        var tradeprofit = $(this).data('tradeprofit');

        $.ajax({
            url: '../action/ajax-trade-confirm.php',
            type: 'POST',
            dataType: 'json',
            data: {
                trade: trade,
                size:size,
                wallet:wallet,
                current:current,
                stoploss:stoploss,
                tradeprofit:tradeprofit
            },
           success: function(response) {

                // console.log(response);

                if (response.class === 'confirm') {

                    window.location.href = 'trade-order.php';

                } else {

                    alert("Something went wrong. Please contact Veron Investment.");
                }
            }

        });
    });



</script>

</body>
</html>


