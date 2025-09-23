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
        background-color: rgba(103, 98, 98, 0.5);;
        padding: 10px;
        overflow-x: auto;
    }

    .custom-table {
        width: 100%;
        border-collapse: collapse;
    }

    .custom-table th, .custom-table td {
        border-bottom: 1px solid #ddd;
        padding: 10px 15px;
        text-align: center;
        white-space: nowrap;
    }

    .custom-table th {
        background-color:#FFD43B;
        color:black;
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

    .status-open {
        background-color: #28a745;
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
    }

    .status-closed {
        background-color: #dc3545;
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
        .custom-table th, .custom-table td {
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
  background-color:  #000;;
  color: #FFD43B;
  padding: 10px;
  width: 100%;
  margin: 0 auto;
  border-radius: 0 0 10px 10px;
}

</style>

<div class="back-btn">
    <a href="support.php">
        <button class="btn btn-warning">
            <i class="fas fa-reply me-2"></i> Go to form
        </button>
    </a>
</div>

<div class="container">
    <div class="top-bar">
        <h3>
            <i class="fa-solid fa-headset" style="color: #FFD43B;"></i> <strong>Support History</strong>
        </h3>
    </div>

    <div class="dashboard">
        <?php if ($dbcon->countRows("support", " `user_id`='{$userData['userid']}'") > 0) { ?>
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Sl. No.</th>
                        <th>Ticket Id</th>
                        <th>Messages</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    foreach ($dbcon->fetch("support", " `user_id`='{$userData['userid']}'", "id", "DESC") as $fetchdata) {
                    ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><a href="support-detail.php"><?php echo $fetchdata['tkt_id']; ?></a></td>
                            <td>
                                <a href="support-detail.php?tcode=<?php echo base64_encode($fetchdata['tkt_id']); ?>">
                                    <span class="badge"><?php echo mb_strimwidth(ucfirst($fetchdata['message']), 0, 15, '...'); ?></span>
                                </a>
                            </td>
                            <td><?php echo $fetchdata['date']; ?></td>
                            <td>
                                <a href="support-detail.php?tcode=<?php echo base64_encode($fetchdata['tkt_id']); ?>">
                                    <span class="<?php echo $fetchdata['status'] == '1' ? 'status-open' : 'status-closed'; ?>">
                                        <?php echo $fetchdata['status'] == '1' ? 'Open' : 'Closed'; ?>
                                    </span>
                                </a>
                            </td>
                        </tr>
                    <?php $i++;
                    } ?>
                </tbody>
            </table>
    </div>
    <div class="table-footer">
  <p>Records: <?php echo $i - 1; ?></p>
</div>
        <?php } else { ?>
            <p class="text-center mt-4">No Support History Found.</p>
        <?php } ?>
    </div>
</div>

<?php include_once("../includes/footer.php"); ?>
