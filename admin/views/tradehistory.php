<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Trade History</title>
  <style>
   .status-open {
      background: #d4edda; color: #155724;
      font-weight: bold; padding: 5px 8px;
      border-radius: 4px;
   }
   .editable {
     background: #f0f8ff;
     cursor: pointer;
   }
   .editable:focus {
     outline: 2px solid #007bff;
     background: #fff;
   }
   .non-editable {
     background: #f9f9f9;
     color: #666;
     cursor: not-allowed;
   }
   #myTable {
     width: 100%;
     border-collapse: collapse;
   }
   #myTable th, #myTable td {
     padding: 4px 6px;
     text-align: center;
     border: 1px solid #ddd;
   }
   #myTable tfoot td {
     border: none !important;
   }
   .alert-success {
      background: #d4edda;
      color: #155724;
      padding: 8px 12px;
      border-radius: 5px;
      margin-bottom: 10px;
   }
   .alert-danger {
      background: #f8d7da;
      color: #721c24;
      padding: 8px 12px;
      border-radius: 5px;
      margin-bottom: 10px;
   }
  </style>
</head>
<body>
<div class="content">
  <div>
    Current Price: <span id="CurrentTrade"></span><br>
    Buy Price: <span id="BuyTrade"></span><br>
    Sell Price: <span id="SaleTrade"></span><br>
    Trade Amount: <input type="text" id="tradeamnt">
  </div>

  <h2>Trade History</h2>

  <div style="margin-bottom:15px;">
    <a href="index.php?action=generatePdf&type=1"
       style="padding:8px 12px; background:#dc3545; color:#fff; text-decoration:none; border-radius:4px; margin-right:8px;" target="_blank">
        Export to PDF
    </a>
    <a href="index.php?action=exportOpenOrdersExcel"
       style="padding:8px 12px; background:#28a745; color:#fff; text-decoration:none; border-radius:4px;">
        Export to Excel
    </a>
</div>
  <div id="messageBox" style="margin-bottom:10px;"></div>
  <?php
  $totalProfit  = 0;
  $totalSwap    = 0;
  $totalvolume  = 0;
  $hasOpen      = false;

  if (!empty($tradeOrders) && is_array($tradeOrders)) {
      foreach ($tradeOrders as $r) {
          if ($r["status"] == 1) {
              $hasOpen = true;
          }
      }
  }
  ?>
<div style="text-align:right">
  <input type="number" id="globalSwap" placeholder="Enter Swap Value">
  <button onclick="applySwapToOpen()">Apply Swap to Open Trades</button>
</div>

  <table id="myTable" class="display" style="width:100%" border="1" cellpadding="5">
    <thead>
      <tr>
        <th>OID</th>
        <th>UID</th>
        <th>BDate</th>
        <th>Valume</th>
        <th>BPrice</th>
        <th>SLoss</th>
        <th>TProfit</th>
        <th>Swap</th>
        <?php if ($hasOpen) { ?>
          <th>RTProfit</th>
        <?php } ?>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if (!empty($tradeOrders) && is_array($tradeOrders)) {
          foreach ($tradeOrders as $row) {
              if ($row["status"] != 1) continue;
              $totalProfit += (float) $row["profit"];
              $totalSwap   += (float) $row["swap"];
              $totalvolume += (float) $row["volume"];
      ?>
        <tr data-status="<?php echo $row["status"]; ?>">
          <td><?php echo $row["order_id"]; ?></td>
          <td><?php echo $row["user_id"]; ?></td>
          <td><?php echo $row["buy_date"]; ?></td>
          <td><?php echo $row["volume"]; ?></td>
          <td class="buy-price" data-buy="<?php echo $row["buy_price"]; ?>">
             <?php echo $row["buy_price"]; ?>
          </td>
          <td><?php echo $row["stop_loss"]; ?></td>
          <td class="trade-profit" data-dbprofit="<?php echo $row["trade_profit"]; ?>">
             <?php echo $row["trade_profit"]; ?>
          </td>
          <td contenteditable="true" class="editable" data-id="<?php echo $row["id"]; ?>">
            <?php echo $row["swap"]; ?>
          </td>

          <?php if ($hasOpen) { ?>
          <td class="rt-profit-cell">
            <?php echo "0.00"; ?>
          </td>
          <?php } ?>

          <td class="status">
            <span class="status-open">Open</span>
          </td>
        </tr>
      <?php
          }
      }
      ?>
    </tbody>
    <tfoot>
      <tr style="font-weight:bold; background:#f1f1f1;">
        <td colspan="4" align="right">Total:</td>
        <td><?php echo number_format($totalvolume, 2); ?></td>
        <td></td>
        <td></td>
        <td><?php echo number_format($totalSwap, 2); ?></td>
        <?php if ($hasOpen) { ?>
          <td id="totalRtProfit"></td>
        <?php } ?>
        <td></td>
      </tr>
    </tfoot>
  </table>
</div>
</body>
</html>
