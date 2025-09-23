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
        backdrop-filter: blur(60px);
        /* blur background */
        -webkit-backdrop-filter: blur(60px);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        font-size: 1.2em;
        width: 100%;

    }

    .custom-table tbody td {
        border: 1px dotted #e5a8a8ff;
        padding: 3px;
        margin-bottom: 5px;
    }

    .custom-table {
        width: 100%;
    }

    input {
        padding: 5px;
        font-size: 16px;
        color: black;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    }

    #updated-value {
        font-weight: semi-bold;
    }
</style>

<div class="d-flex justify-content-between align-item-center gap-4">
  <div> <a class="text-end me-2" href="trade.php">
    <button class="btn btn-warning end"><i class="fas fa-add me-2"></i>Buy New Trade </button>
    </a> <a class="text-end" href="trade-history.php">
    <button class="btn btn-warning end"><i class="fas fa-history me-2"></i>Trade History</button>
    </a> </div>
  <div class="d-flex justify-content-evenly align-item-center gap-4">
    <h3 class="my-4 d-flex gap-3  "> <span class=""> <img src="../assets/images/30.png" alt="image"> </span> <span class="dashboard-body__title-text text-white fs-3"> Your Trade Order </span> </h3>
  </div>
  <div>
    <div>
      <div class="" style="margin:1rem; color:white;">
        <div class="dashboard-card__top">
          <p class="dashboard-card__title mb-0">
          <h6 class="account-item__title fs-4">Current Trade Rate</h6>
          </p>
        </div>
        <h2 class="dashboard-card__gold fs-2 mt-3 fw-4"><span id="CurrentTrade"></span> <span>USD</span> </h2>
        <p class="dashboard-card__desc"> <span class="goldTotalAmount"></span> <span class="fs-4 percentChangeBadge" style="color: #08ff0cff; font-weight:700;"><i> Buy $</i> <span id="BuyTrade"></span> USD </span> </p>
        </h2>
        <p class="dashboard-card__desc"> <span class="goldTotalAmount"></span> <span class=" fs-4 percentChangeBadge" style="color: #fc0400ff; font-weight:700;"><i>Sale $</i> <span id="SaleTrade"></span> USD </span> </p>
      </div>
    </div>
  </div>
</div>

<!--<div class="container">-->
<!--  <div class="row">-->
<!--    <div class="dashboard">-->


<div class="container mt-4">
    <div class="table-responsive custom-table" style=" background: rgba(42, 40, 40, 0.39); ">
      
      <table class=" table-bordered rounded  text-white p-4 w-100">
  <thead>
    <tr>
      <th>Order Id</th>
      <th>Buy Time</th>
      <th>Buy Date</th>
      <th>Type</th>
      <th>Volume</th>
      <th>Buy Price</th>
      <th>Stop Loss</th>
      <th>Trade Profit</th>
      <th>Price</th>
      <th>Profit</th>
      <th>Swap</th>
      <th>Comm</th>
      <th>Status</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $rows = $dbcon->fetch("trade_history", "`user_id`='$userId'", "id", "DESC");
    if (!empty($rows)) {
        $i = 1;
        foreach ($rows as $fetchdata) {
            $orderID   = $fetchdata['order_id'];
            $datetime  = $fetchdata['buy_date'];
            [$date, $time] = explode(' ', $datetime);

            // Status badge setup
            $statusMap = [
                1 => ['label' => 'Open', 'class' => 'btn', 'style' => 'background-color:#4de516ff;'],
                0 => ['label' => 'Closed', 'class' => 'btn text-white', 'style' => 'background-color:#e70427;'],
                2 => ['label' => 'Pending', 'class' => 'btn text-black', 'style' => 'background-color:#ffc107;'],
            ];
            $status = $statusMap[$fetchdata['status']] ?? ['label' => 'Unknown', 'class' => 'btn', 'style' => 'background-color:grey;'];
            ?>
            <tr>
              <td><?= $orderID; ?></td>
              <td><?= $time; ?></td>
              <td><?= $date; ?></td>
              <td><?= htmlspecialchars($fetchdata['type']); ?></td>
              <td><?= $fetchdata['volume']; ?></td>
              <td><?= $fetchdata['buy_price']; ?></td>

              <!-- Stop Loss Input -->
              <td>
                <input class="trade-field"  type="text" data-field="stop_loss"  data-order-id="<?= $orderID; ?>" name="stop_loss" placeholder="SL" required style="width: 90px; background-color: #2c251a; color:white;"   value="<?= $fetchdata['stop_loss']; ?>"/>
              </td>

              <!-- Trade Profit Input -->
              <td>
                <input class="trade-field"  type="text" data-field="trade_profit"  data-order-id="<?= $orderID; ?>"  name="trade_profit" placeholder="TP" required style="width: 90px; background-color: #2c251a; color:white;"  value="<?= $fetchdata['trade_profit']; ?>" />
              </td>

              <td>price</td>
              <td><?= $fetchdata['profit']; ?></td>
              <td>-<?= $fetchdata['swap']; ?></td>
              <td><?= $fetchdata['commission']; ?></td>

              <!-- Status -->
              <td><a class="<?= $status['class']; ?>" style="<?= $status['style']; ?>"><?= $status['label']; ?></a></td>

              <!-- Action -->
              <td>
                <a class="btn text-white" style="background-color:#e52016ff;">
                  <i class="fa-solid fa-list"></i> Details
                </a>
              </td>
            </tr>
        <?php $i++; } 
    } ?>
  </tbody>

  <tfoot>
    <tr>
      <th colspan="14">
        <p>Records: <span id="data-count"><?= isset($i) ? $i-1 : 0; ?></span></p>
      </th>
    </tr>
  </tfoot>
</table>

    </div>
  </div>
<!--</div>-->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    $(".trade-field").on("keyup", function () {
        let input    = $(this);
        let val      = $(this).val();
        let field    = $(this).data("field");  
        let order_id = $(this).data("order-id");

        console.log(val);
        console.log(field);
        console.log(order_id);

        // restrict max 7 chars
        if (val.length > 7) {
            $(this).val(val.substring(0, 7));
            val = $(this).val();
            console.log("Trimmed:", val);
        }

        // always send update if not empty
        if (val !== "" && order_id !== "") {
            $.ajax({
                url: "update_Trade.php",
                type: "POST",
                data: { 
                    field: field, 
                    value: val, 
                    order_id: order_id 
                },
                success: function (res) {
                    console.log(field + " updated:", res);
                     input.css("border", "2px solid green");
                }
            });
        }
    });
});

</script>
<?php   include_once("../includes/footer.php");?>
