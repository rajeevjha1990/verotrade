<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo $statusType; ?> Withdraw</title>
    <style>
        /* Modal CSS */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background: #fff;
            margin: 10% auto;
            padding: 20px;
            border-radius: 8px;
            width: 400px;
            max-width: 90%;
        }

        .modal-header {
            font-weight: bold;
            margin-bottom: 10px;
        }

        .close {
            float: right;
            cursor: pointer;
            font-size: 20px;
        }

        .account-detail p {
            margin: 5px 0;
        }
    </style>
</head>

<body>
    <div class="content">
        <h2><?php echo $statusType; ?> Withdraw</h2>

        <?php if (!empty($_SESSION['success_message'])) { ?>
            <div style="background:#d4edda; color:#155724; padding:8px; border-radius:4px; margin-bottom:10px;">
                <?= $_SESSION['success_message'];
                unset($_SESSION['success_message']); ?>
            </div>
        <?php } ?>

        <?php if (!empty($_SESSION['error_message'])) { ?>
            <div style="background:#f8d7da; color:#721c24; padding:8px; border-radius:4px; margin-bottom:10px;">
                <?= $_SESSION['error_message'];
                unset($_SESSION['error_message']); ?>
            </div>
        <?php } ?>
    <div style="margin-bottom:15px;">
        <a href="index.php?action=exportWithdrawPdf&status=<?php echo strtolower($statusType); ?>"
           style="padding:8px 12px; background:#dc3545; color:#fff; text-decoration:none; border-radius:4px; margin-right:8px;"target="_blank">
            Export to PDF
        </a>
        <a href="index.php?action=exportWithdrawExcel&status=<?php echo strtolower($statusType); ?>"
           style="padding:8px 12px; background:#28a745; color:#fff; text-decoration:none; border-radius:4px;">
            Export to Excel
        </a>
    </div>
        <table id="myTable" class="display" style="width:100%" border="1" cellpadding="5">
            <thead>
                <tr>
                    <th>Txn No</th>
                    <th>Requested INR</th>
                    <th>Paid USD</th>
                    <th>User ID</th>
                    <th>Acnt Details</th>
                    <th>Status</th>
                    <th>Reqst Date</th>
                    <th>Respns Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($allwithdraw) && is_array($allwithdraw)) { ?>
                    <?php foreach ($allwithdraw as $row) { ?>
                        <tr>
                            <td><?php echo $row['txn_no']; ?></td>
                            <td><?php echo $row['req_inr']; ?></td>
                            <td><?php echo $row['paid_usd']; ?></td>
                            <td><?php echo $row['userid']; ?></td>
                            <td>
                                <a href="javascript:void(0)"
                                    onclick="openModal('<?php echo $row['account_name']; ?>','<?php echo $row['ifsc_code']; ?>','<?php echo $row['account_no']; ?>')">View
                                    Account</a>
                            </td>
                            <td>
                                <?php if ((int) $row['status'] === 0) { ?>
                                    <form method="post" action="index.php?action=updateWithdrawStatus" style="margin:0;">
                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                        <input type="hidden" name="userid" value="<?php echo $row['userid']; ?>">
                                        <input type="hidden" name="requsd" value="<?php echo $row['paid_usd']; ?>">
                                        <select name="status" data-current="0" onchange="confirmPopup(this)">
                                            <option value="0" selected>Pending</option>
                                            <option value="1">Success</option>
                                            <option value="2">Rejected</option>
                                        </select>
                                    </form>
                                <?php } elseif ((int) $row['status'] === 1) { ?>
                                    Success
                                <?php } else { ?>
                                    Rejected
                                <?php } ?>
                            </td>
                            <td><?php echo date("d-m-y", strtotime($row['req_date'])); ?></td>
                            <td><?php echo date("d-m-y", strtotime($row['res_date'])); ?></td>
                        </tr>
                    <?php }
                } ?>
            </tbody>
        </table>
    </div>

    <!-- Modal -->
    <div id="accountModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <div class="modal-header">Account Details</div>
            <div class="account-detail">
                <p><b>Account Name:</b> <span id="modalAccountName"></span></p>
                <p><b>IFSC Code:</b> <span id="modalIfscCode"></span></p>
                <p><b>Account No:</b> <span id="modalAccountNo"></span></p>
            </div>
        </div>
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
                    selectElement.value = oldValue;
                }
            });
        }

        // Modal Functions
        function openModal(accountName, ifscCode, accountNo) {
            document.getElementById("modalAccountName").innerText = accountName;
            document.getElementById("modalIfscCode").innerText = ifscCode;
            document.getElementById("modalAccountNo").innerText = accountNo;
            document.getElementById("accountModal").style.display = "block";
        }

        function closeModal() {
            document.getElementById("accountModal").style.display = "none";
        }

        window.onclick = function (event) {
            const modal = document.getElementById("accountModal");
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
</body>

</html>
