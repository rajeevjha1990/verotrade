<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $statusType; ?> Deposit Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 15px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
    <h2><?php echo $statusType; ?> Deposit Report</h2>
    <table>
        <thead>
            <tr>
                <th>User ID</th>
                <th>Txn No</th>
                <th>Requested USD</th>
                <th>Paid INR</th>
                <th>UTR No</th>
                <th>Status</th>
                <th>Request Date</th>
                <th>Response Date</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($deposits) && is_array($deposits)) { ?>
            <?php foreach($deposits as $row) { ?>
                <tr>
                    <td><?php echo $row['userid']; ?></td>
                    <td><?php echo $row['txn_no']; ?></td>
                    <td><?php echo $row['req_usd']; ?></td>
                    <td><?php echo $row['paid_inr']; ?></td>
                    <td><?php echo $row['utr_no']; ?></td>
                    <td>
                        <?php
                            if ((int)$row['status'] === 0) echo "Pending";
                            elseif ((int)$row['status'] === 1) echo "Success";
                            else echo "Failed";
                        ?>
                    </td>
                    <td><?php echo $row['req_date']; ?></td>
                    <td><?php echo $row['res_date']; ?></td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="8">No deposits found</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</body>
</html>
