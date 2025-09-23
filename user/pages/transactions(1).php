<?php include_once("../includes/header.php");
$sql = "SELECT SUM(paid_usd) as total FROM withdraw_request WHERE status=0";
$sql1 = "SELECT SUM(paid_usd) as total FROM withdraw_request WHERE status=1";
$sql2 = "SELECT SUM(req_usd) as total FROM deposit_request WHERE status=0";
$sql3 = "SELECT SUM(req_usd) as total FROM deposit_request WHERE status=1";
$result =  $dbcon->executeQuery($sql);
$result1 =  $dbcon->executeQuery($sql1);
$result2 =  $dbcon->executeQuery($sql2);
$result3 =  $dbcon->executeQuery($sql3);
$totalpendingw = $result->fetch_assoc();
$totalwithdraw = $result1->fetch_assoc();
$totalpendingd = $result2->fetch_assoc();
$totaldeposit = $result3->fetch_assoc();
?>

<style>

  .container {
    padding: 20px;
    max-width: 1200px;
    margin: auto;
    width: 90%;
  }

  .row {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
  }

  @media (max-width: 780px) {
    .row {
      flex-direction: column;
      align-items: center;
    }
      .container {
        width: 95%;
      }
  }

  .dashboard {
    flex: 1;
    width: 100%;
    padding: 20px;
    min-height: 180px;
    border-radius: 20px;
    background: rgba(102, 99, 99, 0.57);
    color: #ffffff;
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: stretch;
    transition: transform 0.3s ease;
  }

  .dashboard:hover {
     box-shadow: 0 8px 25px goldenrod;
  }

  .top-bar {
    background-color: #000;
    border-top-left-radius: 15px;
    border-top-right-radius: 15px;
    padding: 12px 20px;
    text-align: center;
    margin-bottom: 15px;
  }

  .top-bar h3 {
    margin: 0;
    font-size: 1.6rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    font-size: 1.1rem;
    color:wh;
  }

  table td {
    
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
   
    text-align: start;
  }

  table tr:last-child td {
    border-bottom: none;
  }

.table-footer {
        text-align: center;
        background-color: #000;
        ;
      
        padding: 10px;
        width: 100%;
        margin: 0 auto;
        border-radius: 0 0 10px 10px;
    }

  .fa-money-bill-transfer {
    color: #FFD43B;
  }
</style>

<div class="container">
  <div class="row">
    <!-- Deposit History -->
    <div class="col-lg-6 col-sm-12 dashboard">
      <div class="top-bar">
        <h3>
          <i class="fa-solid fa-money-bill-transfer" style="color: #FFD43B;"></i> <strong>Deposit History</strong>
        </h3>
      </div>
      <table>
        <tr>
          <td>
            Total Deposit Amount:
            
          </td>
          <td style="font-weight:700">
             <i class="fa-solid fa-dollar-sign"></i>
            <?php echo number_format($totaldeposit['total'], 2); ?>
          </td>
        </tr>
        <tr>
          <td>
            Total Requested Amount:
           
          </td>
          <td style="font-weight:700">
             <i class="fa-solid fa-dollar-sign"></i>
            <?php echo number_format($totalpendingd['total'], 2); ?>
          </td>
        </tr>
      </table>
      <a href="deposit-list.php">
      <div class="table-footer mt-3">
        <h3>
           <i class="fas fa-reply me-2"  style="color: #FFD43B;"></i> <strong> Go to Deposit History</strong>
        </h3>
       </div>
       </a>
    </div>

    <!-- Withdrawal History -->
    <div class="col-lg-6 col-sm-12 dashboard">
      <div class="top-bar">
        <h3>
          <i class="fa-solid fa-money-bill-transfer" style="color: #FFD43B;"></i> <strong>Withdrawal History</strong>
        </h3>
      </div>
      <table>
        <tr>
          <td>
            Total Withdrawal Amount:
            
          </td>
          <td style="font-weight:700">
             <i class="fa-solid fa-dollar-sign"></i>
            <?php echo number_format($totalwithdraw['total'], 2); ?>
          </td>
        </tr>
        <tr>
          <td>
            Total Requested Amount:
           
          </td>
          <td style="font-weight:700"> <i class="fa-solid fa-dollar-sign"></i>
            <?php echo number_format($totalpendingw['total'], 2); ?></td>
        </tr>
      </table>
      <a href="withdraw-list.php">
       <div class="table-footer mt-3">
        <h3>
           <i class="fas fa-reply me-2"  style="color: #FFD43B;"></i> <strong> Go to Withdrawal History</strong>
        </h3>
       </div>
       </a>
    </div>
  </div>
</div>

<?php include_once("../includes/footer.php"); ?>
