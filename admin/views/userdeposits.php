<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $statusType; ?> Deposit</title>
</head>
<body>

<div class="content">
    <h2><?php echo $statusType; ?> Deposit</h2>
    <?php if (!empty($_SESSION['success_message'])) { ?>
    <div style="background:#d4edda; color:#155724; padding:8px; border-radius:4px; margin-bottom:10px;">
        <?= $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
    </div>
<?php } ?>

<?php if (!empty($_SESSION['error_message'])) { ?>
    <div style="background:#f8d7da; color:#721c24; padding:8px; border-radius:4px; margin-bottom:10px;">
        <?= $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
    </div>
<?php } ?>
    <div style="margin-bottom:15px;">
        <a href="index.php?action=exportDepositsPdf&status=<?php echo strtolower($statusType); ?>"
           style="padding:8px 12px; background:#dc3545; color:#fff; text-decoration:none; border-radius:4px; margin-right:8px;"target="_blank">
            Export to PDF
        </a>
        <a href="index.php?action=exportDepositsExcel&status=<?php echo strtolower($statusType); ?>"
           style="padding:8px 12px; background:#28a745; color:#fff; text-decoration:none; border-radius:4px;">
            Export to Excel
        </a>
    </div>

    <table id="myTable" class="display" style="width:100%" border="1" cellpadding="5">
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
                        <?php if ((int)$row['status'] === 0) { ?>
                            <form method="post" action="index.php?action=updateDepositStatus" style="margin:0;">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="userid" value="<?php echo $row['userid']; ?>">
                                <input type="hidden" name="requsd" value="<?php echo $row['req_usd']; ?>">
                                <select name="status"
                                        data-current="0"
                                        onchange="confirmPopup(this)">
                                    <option value="0" selected>Pending</option>
                                    <option value="1">Success</option>
                                    <option value="2">Failed</option>
                                </select>
                            </form>
                        <?php } elseif ((int)$row['status'] === 1) { ?>
                            Success
                        <?php } else { ?>
                            Failed
                        <?php } ?>
                    </td>
                    <td><?php echo $row['req_date']; ?></td>
                    <td><?php echo $row['res_date']; ?></td>
                </tr>
            <?php } } ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmPopup(selectElement) {
    const form = selectElement.form;
    const newStatus = selectElement.options[selectElement.selectedIndex].text;
    const oldValue = selectElement.getAttribute("data-current");

    Swal.fire({
        title: 'Are you sure?',
        text: "Change status to " + newStatus + "?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, change it!',
        cancelButtonText: 'No'
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        } else {
            // reset to old value
            selectElement.value = oldValue;
        }
    });
}
</script>

</body>
</html>
