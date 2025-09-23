<?php include_once("../common/application-top.php"); ?>
<?php include_once("../includes/header.php"); ?>

<style>
    .container {
        margin: 20px auto;
        padding: 20px;
        border-radius: 15px;
        background: rgba(255, 255, 255, 0.5);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        box-shadow: 0 4px 10px rgba(168, 209, 17, 0.76);
        width: 80%;
        max-width: 1100px;
    }

    .dashboard {
        background-color: rgba(22, 22, 22, 0.98);
        color: whitesmoke;
        padding: 10px;
        overflow-x: auto;
    }

    .custom-table {
        width: 100%;
        border-collapse: collapse;
    }

    .custom-table th,
    .custom-table td {
        border-bottom: 1px solid #ddd;
        padding: 10px 15px;
        text-align: center;
        white-space: nowrap;
    }

    .custom-table th {
        background-color: #FFD43B;
        color: black;
        text-transform: uppercase;
        font-size: 14px;
        letter-spacing: 1px;
    }

    .custom-table tbody tr:hover {
        background-color: goldenrod;
    }

    .custom-table td a {
        text-decoration: none;

    }

    .custom-table td a:hover {
        text-decoration: underline;
    }

    .badge {
        padding: 5px 10px;
        font-size: 13px;
        border-radius: 10px;
        background-color: cornflowerblue;
        color: white;
    }

    .status-success {
        background-color: #28a745;
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
    }

    .status-failed {
        background-color: #dc3545;
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
    }

    .status-pending {
        background-color: #3594dcff;
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
    }

    .top-bar {
        background-color: #000;
        color: #FFD43B;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
        padding: 20px;
        text-align: center;
    }

    .top-bar h3 {
        margin: 0;
        font-size: 1.5rem;
    }

    .back-btn {
        margin: 10px 0;
    }

    .back-btn .btn {
        background-color: #ffc107;
        color: #000;
        font-weight: bold;
        border: none;
    }

    .back-btn .btn:hover {
        background-color: #e0a800;
    }

    @media (max-width: 768px) {

        .custom-table th,
        .custom-table td {
            font-size: 12px;
            padding: 8px;
        }

        .top-bar h3 {
            font-size: 1.2rem;
        }

        .container {
            width: 95%;
        }
    }

    .table-footer {
        text-align: center;
        background-color: #000;
        ;
        color: #FFD43B;
        padding: 10px;
        width: 100%;
        margin: 0 auto;
        border-radius: 0 0 10px 10px;
    }
</style>

<div class="back-btn">
    <a href="withdraw.php">
        <button class="btn btn-warning">
            <i class="fas fa-reply me-2"></i> Go to form
        </button>
    </a>
</div>
<div class="container">
    <div class="top-bar">
        <h3>
            <i class="fa-solid fa-money-bill-transfer" style="color: #FFD43B;"></i> <strong>Withdrawal History</strong>
        </h3>
    </div>


    <?php if (isset($_SESSION['errors'])) { ?>
        <div class="alert alert-danger mt-2">
            <ul class="mb-0">
                <?php foreach ($_SESSION['errors'] as $error): ?>
                    <li>
                        <?= htmlspecialchars($error) ?>
                    </li>
                <?php endforeach;
                unset($_SESSION['errors']); ?>
            </ul>
        </div>
    <?php } ?>
    <?php if (isset($_SESSION['success'])) { ?>
        <div class="alert alert-success mt-2">
            <ul class="mb-0">
                <?php $success = $_SESSION['success'];  ?>
                <li>
                    <?= htmlspecialchars($success) ?>
                </li>
            </ul>
        </div>
    <?php }
    unset($_SESSION['success']); ?>
    <div class="dashboard">
        <?php if ($dbcon->countRows("withdraw_request",  "`userid`='{$userData['userid']}'") > 0) { ?>

            <table class="custom-table">
                <thead>
                         <tr>
                             <th style="white-space: nowrap;">Sl. No.</th>
                             <th style="white-space: nowrap;">Txn No.</th>
                             <th style="white-space: nowrap;">Requsted</th>                             
                             <th style="white-space: nowrap;">Paid</th>
                             <th style="white-space: nowrap;">Date</th>
                             <th style="white-space: nowrap;">Status</th>
                         </tr>
                     </thead>

                     <tbody>
                         <?php 
                                $i = 1;
                                foreach ($dbcon->fetch("withdraw_request", "`userid`='{$userData['userid']}'", "id", "DESC") as $fetchdata) {
                            ?>
                                 <tr>
                                     <td><?php echo $i; ?> </td>
                                     <td style="white-space: nowrap;"> <?php echo $fetchdata['txn_no']; ?></td>
                                     <td style="white-space: nowrap; color:#dc3545;"><i class="fa-solid fa-indian-rupee-sign"></i><?php echo $fetchdata['req_inr']; ?></td>                                     
                                     <td style="white-space: nowrap; color:#28a745;"> <i class="fa-solid fa-dollar-sign"></i><?php echo $fetchdata['paid_usd']; ?></td>
                                     <td style="white-space: nowrap;"><?php echo $fetchdata['req_date']; ?></td>
                                     <?php if ($fetchdata['status'] == 0) {
                                $status = 'Pending';
                                $class = 'status-pending';
                            } elseif ($fetchdata['status'] == 1) {
                                $status = 'Success';
                                $class = 'status-success';
                            } else {
                                $status = 'Failed';
                                $class = 'status-failed';
                            }; ?>
                            <td>

                                <span class="<?php echo $class; ?>">
                                    <?php echo $status ?>
                                </span>
                            </td>
                        </tr>

                    <?php $i++;
                    }
                    ?>
                </tbody>
            </table>
            </table>

    </div>
    <div class="table-footer">
        <p>Records: <?php echo $i - 1; ?></p>

    <?php } else { ?>
        <p class="text-center mt-4">No Withdrawal History Found.</p>
    <?php } ?>
    </div>
</div>

<?php include_once("../includes/footer.php"); ?>