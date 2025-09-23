<?php include_once ("../common/application-top.php");?>

<?php   include_once("../includes/header.php");?>

<?php 
    $userId = $_SESSION['user_id']; 
?>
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
      padding: 20px;
      min-height: 120px;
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
    
    /* Only apply borders to table body cells */
.custom-table tbody td {
    border: 1px dotted #e5a8a8ff; /* Adjust color as needed */
    padding:3px;
    margin-bottom:5px;
}
.custom-table{
    width:90%;
}

    input {
      padding: 5px;
      font-size: 16px;
      color:black;
       background: rgba(42, 40, 40, 0.39); 
      color: white;
      backdrop-filter: blur(10px); /* blur background */
      -webkit-backdrop-filter: blur(10px);
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    }
    #updated-value {
      
      font-weight: semi-bold;
    }
  

</style>

 
<div class="d-flex justify-content-between align-item-center gap-4">
    <div>
        <a class="text-end me-2" href="trade.php">
            <button class="btn btn-warning end"><i class="fas fa-add me-1"></i>Buy New Trade </button>
        </a>
        <a class="text-end" href="trade-order.php">
            <button class="btn btn-warning end"><i class="fa-solid fa-boxes-stacked me-1 "></i>Trade Order</button>
        </a> 
    </div>
    
         
    <div class="d-flex justify-content-evenly align-item-center gap-4">
        <h3 class="my-4 d-flex gap-3  ">
            <span class="">
                <i class="fas fa-history text-light fs-2"></i>
            </span>
            <span class="dashboard-body__title-text text-white fs-3">
                Trade History 
            </span>
        </h3> 
    </div>  

    <div></div>

</div>
   
 
<div class="container">
    <div class="row">
        <div class="dashboard">
            <table  class="custom-table">
                <thead>
                    <tr>   
                        <th>Order Id</th>     
                        <th>Buy Date</th>
                        <th>Sell Date</th>
                        <th>Type</th>
                        <th>Volume</th>
                        <th>$ Price</th>
                        <th>Buy Price</th>
                        <th>Stop Loss</th>
                        <th>Trade Profit</th>
                        <th>Sell Price</th>
                        <th>Profit</th>
                        <th>swap</th>
                        <th>Commission</th>
                        <th>Status</th>
                    </tr>  
                </thead>
                <tbody>
                    <?php if($dbcon->countRows("trade_history") > 0) {
                    $i=1;foreach($dbcon->fetch("trade_history","`user_id`= '$userId'") as $fetchdata){
                    ?>
                    <tr>
                        <td> <?php echo $fetchdata['order_id'];?></td>
                        <td> <?php 
                            echo $fetchdata['buy_date'];                 
                            // $datetime = $fetchdata['buy_date'];
                            // list($date, $time) = explode(' ', $datetime);
                            // echo $time;
                        
                            //  $datetimeStr = $fetchdata['time']; // e.g., "2025-08-29 08:19:28"
                            // // Create a DateTime object
                            // $datetime = new DateTime($datetimeStr);

                            // // Format date as: day-month-year (e.g., 29-08-2025)
                            // $date = $datetime->format('d-m-Y');

                            // // Format time with AM/PM
                            // $time = $datetime->format('h:i:s A');

                            // echo "Date: " . $date . "\n";
                            // echo "Time: " . $time . "\n";

                        ?></td>
                        <td><?php
                                echo $fetchdata['sell_date'];  
                            //     $datetime = $fetchdata['buy_date'];
                            // list($date, $time) = explode(' ', $datetime);
                            // echo $date;
                            ?>
                        </td>

                        <td class=""> <?php echo $fetchdata['type']; ?></td>
                        <td> <?php echo $fetchdata['volume']; ?></td>
                        <td> <?php echo $fetchdata['price']; ?></td>
                        <td> <?php echo $fetchdata['buy_price']; ?></td>

                        <td>
                            <?php echo $fetchdata['stop_loss']; ?>
                        </td>
                        <td>
                            <?php echo $fetchdata['trade_profit']; ?>
                        </td>
                        <td> <?php echo $fetchdata['sell_price']; ?></td>

                        <td> <?php echo $fetchdata['profit']; ?></td>

                        <td> 
                            <?php echo "-".$fetchdata['swap']; ?>
                        </td>

                        
                        <td> <?php echo $fetchdata['commission']; ?></td>
                    
                        <!-- <php if($fetchdata['status'] == 1){ ?>
                                <td> <a  class="btn" style="background-color: #4de516ff;"> <?php echo 'Open';?></a>
                            </td>  
                        <php  } ?> -->

                        <!-- <php if($fetchdata['status'] == 0){ ?>
                                <td> <a class="btn text-white" style="background-color: #e70427;" ><?php echo 'Closed';?></a></td>
                        <php  } ?>  
                        
                        <php if($fetchdata['status'] == 2){ ?>
                                <td> <a class="btn text-black" style="background-color: #ffc107;" ><?php echo 'Pending';?></a></td>
                        <php  } ?>  -->
                        
                        <td >
                            <a  class="btn" style="background-color: #e52016ff; color: white;" ><?php echo 'Sold & Closed' ;?></a>
                        </td> 
                            
                    </tr>
                    <?php  $i++;}} ?>
                </tbody>
                <tfoot>               
                    <div class="my-3">
                        <center><p> Records: <span id="data-count"><?php echo $i-1;?> </span></p></center>
                    </div> 
                </tfoot>
            </table>   
            
        </div>
    </div>
</div>


<?php   include_once("../includes/footer.php");?>