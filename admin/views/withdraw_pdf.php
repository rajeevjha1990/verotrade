<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo $statusType; ?> Withdraw Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h2 { text-align: center; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: center; }
        th { background-color: #f2f2f2; }
    </style>
</head>

<body>
    <h2><?php echo $statusType; ?> Withdraw Report</h2>
    <table>
        <thead>
            <tr>
                <th>Txn No</th>
                <th>Requested INR</th>
                <th>Paid USD</th>
                <th>User ID</th>
                <th>Account Name</th>
                <th>IFSC</th>
                <th>Account No</th>
                <th>Status</th>
                <th>Request Date</th>
                <th>Response Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($withdraws) && is_array($withdraws)) { ?>
                <?php foreach ($withdraws as $row) { ?>
                    <tr>
                        <td><?php echo $row['txn_no']; ?></td>
                        <td><?php echo $row['req_inr']; ?></td>
                        <td><?php echo $row['paid_usd']; ?></td>
                        <td><?php echo $row['userid']; ?></td>
                        <td><?php echo $row['account_name']; ?></td>
                        <td><?php echo $row['ifsc_code']; ?></td>
                        <td><?php echo $row['account_no']; ?></td>
                        <td>
                            <?php
                                echo ($row['status'] == 0) ? "Pending" :
                                     (($row['status'] == 1) ? "Success" : "Rejected");
                            ?>
                        </td>
                        <td><?php echo date("d-m-Y", strtotime($row['req_date'])); ?></td>
                        <td><?php echo date("d-m-Y", strtotime($row['res_date'])); ?></td>
                    </tr>
                <?php } ?>
            <?php } ?>
        </tbody>
    </table>
</body>

</html>
