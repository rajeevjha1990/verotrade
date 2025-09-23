<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Users Wallet Balance</title>
</head>
<body>
<div class="content">
    <h2>Users Wallet Balance</h2>
        <table id="myTable" class="display" style="width:100%" border="1" cellpadding="5">
        <thead>
            <tr>
                <th>User ID</th>
                <th>Wallet Balance</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if($wallets && is_array($wallets)){
            foreach($wallets as $row){
              ?>
                <tr id="row-<?php echo $row['wallet_user']; ?>">
                    <td><?php echo $row['wallet_user']; ?></td>
                    <td><?php echo $row['balance']; ?></td>
                    <td>
                       <a href="index.php?action=view_user&id=<?php echo $row['wallet_user']; ?>" class="action-link edit-link">View</a>
                    </td>
                </tr>
            <?php } } ?>
        </tbody>
    </table>
</div>
</body>
</html>
