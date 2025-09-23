
<?php include_once ("../common/application-top.php");?>

<?php   include_once("../includes/header.php");?>


<style>
    .row {
        display: flex;
        gap: 20px;
        justify-content: center;
    }
    @media (max-width: 780px) {
        .row {
            display: block;  
        }
    }
    .dashboard {
      margin-top: 10px;
      flex: 1;
      border-radius: 15px;
      background: rgba(42, 40, 40, 0.39); 
      color: white;
      backdrop-filter: blur(60px); /* blur background */
      -webkit-backdrop-filter: blur(60px);
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      font-size: 1.2em;
      width: 100%;
     
    }    
</style>
    
<div class="d-flex justify-content-between align-item-center gap-4">
    <a class="text-end" href="trade-order.php">
        <button class="btn btn-warning end my-4"><i class="fa-solid fa-boxes-stacked  me-2"></i>Trade Order</button>
    </a>
          
    <div class="d-flex justify-content-evenly align-item-center gap-4">
        <h3 class="my-4 d-flex gap-3  ">
            <span class="">
                    <img src="../assets/images/22.png" alt="image">
            </span>
            <span class="dashboard-body__title-text text-white fs-3">
                Trade 
            </span>
        </h3> 
    </div> 
    <div></div>
</div>

                  
<div class="container">
    <div class="row">
        <div class="dashboard  ">
             
            <span class="my-3">Buy New Trade</span>
                        
            <form action="trade-action.php" method="POST">

                <!-- <input type="hidden" name="_token" value="" autocomplete="off"> -->

                <div class="d-flex justify-content-evenly align-item-center gap-4 mt-4">
                    <div class="fs-3">Volume</div>
                    <div class="">
                        <select name="volume" class="dashboard p-2">
                            <option value="0.01" data-price="0.01">0.01</option>
                            <option value="0.02" data-price="0.02">0.02</option>
                            <option value="0.03" data-price="0.03">0.03</option>
                            <option value="0.04" data-price="0.04">0.04</option>
                            <option value="0.05" data-price="0.05">0.05</option>
                            <option value="0.06" data-price="0.06">0.06</option>
                            <option value="0.07" data-price="0.07">0.07</option>
                            <option value="0.08" data-price="0.08">0.08</option>
                            <option value="0.09" data-price="0.09">0.09</option>
                            <option value="0.1" data-price="0.1">0.1</option>
                        </select>
                    </div>
                    <h4> 
                        <span class="fs-3" id="BuyTrade"></span>
                    </h4>
                    <!-- current  = buy price -->
                    <input type="hidden" step="any" class="form--control " placeholder="00.00" name="amount" id="tradeamnt">
                </div>

                <div class="d-flex mt-4 mb-4">
                    <div class="mr-5">
                        <label class="form--label">Stop Loss</label>
                        <input type="number" step="any" class="p-2 dashboard" placeholder="00.00" name="stoploss">
                        
                    </div>
                   
                    <div>
                        <label class="form--label">Trade Profit</label>
                        <input type="number" step="any" class="p-2 dashboard" placeholder="00.00" name="tradeprofit">
                    </div>

                </div>
                <a href="../action/trade.php"><button style="background-color: #ffc107; font-weight:600;" type="submit" class="btn w-100 my-4 fs-5" >Buy By Market</button></a>
            </form>
        </div>
    </div>
</div>
 

<?php   include_once("../includes/footer.php");?>