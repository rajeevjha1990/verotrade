<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Closed Trade History</title>
  <style>
   .status-closed {
      background: #f8d7da; color: #721c24;
      font-weight: bold; padding: 5px 8px;
      border-radius: 4px;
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
  <h2>Closed Trade History</h2>
<div style="margin-bottom:15px;">
  <a href="index.php?action=generatePdf&type=0"
     style="padding:8px 12px; background:#dc3545; color:#fff; text-decoration:none; border-radius:4px; margin-right:8px;" target="_blank">
      Export to PDF
  </a>
  <a href="index.php?action=exportClosedOrdersExcel"
     style="padding:8px 12px; background:#28a745; color:#fff; text-decoration:none; border-radius:4px;">
      Export to Excel
  </a>
</div>

  <div id="messageBox" style="margin-bottom:10px;"></div>
  <?php
  $totalProfit  = 0;
  $totalCommission = 0;
  $totalVolume  = 0;

  if (!empty($closedtradeOrders) && is_array($closedtradeOrders)) {
      foreach ($closedtradeOrders as $r) {
          if ($r["status"] == 0) { // Closed trades
              $totalProfit += (float)$r["profit"];
              $totalCommission += (float)$r["commission"];
              $totalVolume += (float)$r["volume"];
          }
      }
  }
  ?>

  <table id="myTable" class="display" style="width:100%" border="1" cellpadding="5">
    <thead>
      <tr>
        <th>OID</th>
        <th>UID</th>
        <th>BDate</th>
        <th>Volume</th>
        <th>BPrice</th>
        <th>Sell Price</th>
        <th>SLoss</th>
        <th>Profit</th>
        <th>Comm's</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if (!empty($closedtradeOrders) && is_array($closedtradeOrders)) {
          foreach ($closedtradeOrders as $row) {
              if ($row["status"] != 0) continue; // सिर्फ Closed trades
      ?>
        <tr>
          <td><?php echo $row["order_id"]; ?></td>
          <td><?php echo $row["user_id"]; ?></td>
          <td><?php echo $row["buy_date"]; ?></td>
          <td><?php echo $row["volume"]; ?></td>
          <td><?php echo $row["buy_price"]; ?></td>
          <td><?php echo $row["current_rate"]; ?></td>
          <td><?php echo $row["stop_loss"]; ?></td>
          <td><?php echo $row["profit"]; ?></td>
          <td><?php echo $row["commission"]; ?></td>
          <td><span class="status-closed">Closed</span></td>
        </tr>
      <?php
          }
      }
      ?>
    </tbody>
    <tfoot>
      <tr style="font-weight:bold; background:#f1f1f1;">
        <td colspan="3" align="right">Total:</td>
        <td><?php echo number_format($totalVolume, 2); ?></td>
        <td></td>
        <td></td>
        <td></td>
        <td><?php echo number_format($totalProfit, 2); ?></td>
        <td><?php echo number_format($totalCommission, 2); ?></td>
        <td></td>
      </tr>
    </tfoot>
  </table>
</div>
</body>
</html>
