<div class="content">
    <h2>User Details</h2>

    <!-- Row 1: User Info -->
    <div style="margin-bottom:20px;">
        <h3>Basic Information</h3>
        <?php if (!empty($userdetails)) { ?>
            <table border="1" width="100%" cellspacing="0" cellpadding="6">
                <tr><th>User ID</th><td><?php echo $userdetails['userid']; ?></td></tr>
                <tr><th>Name</th><td><?php echo $userdetails['username']; ?></td></tr>
                <tr><th>Email</th><td><?php echo $userdetails['email']; ?></td></tr>
                <tr><th>Balance</th><td><?php echo $userdetails['balance']; ?></td></tr>
                <tr><th>Status</th><td><?php echo $userdetails['status'] == 1 ? 'Active' : 'Inactive'; ?></td></tr>
                <tr><th>Address</th><td><?php echo $userdetails['address']; ?></td></tr>
                <tr><th>Pincode</th><td><?php echo $userdetails['pincode']; ?></td></tr>
            </table>
        <?php } else { ?>
            <p>No user details found.</p>
        <?php } ?>
    </div>

    <!-- Row 2: Wallet History -->
    <div style="margin-bottom:20px;">
        <h3>Transaction History</h3>
        <table border="1" width="100%" cellspacing="0" cellpadding="6">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Post Balance</th>
                    <th>Type</th>
                    <th>Remark</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($wallethistory)) {
                foreach ($wallethistory as $row) { ?>
                    <tr>
                      <td><?php echo date(DATE_TIME_FORMAT, strtotime($row['date'])); ?></td>
                        <td><?php echo $row['amount']; ?></td>
                        <td><?php echo $row['post_balance']; ?></td>
                        <td><?php echo ucfirst($row['trx_type']); ?></td>
                        <td><?php echo $row['remark']; ?></td>
                    </tr>
            <?php } } else { ?>
                    <tr><td colspan="6" align="center">No Wallet History Found</td></tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Row 3: Trade Details -->
    <div>
        <h3>Trade Details</h3>
        <table border="1" width="100%" cellspacing="0" cellpadding="6">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Buy Date</th>
                    <th>Sell Date</th>
                    <th>Type</th>
                    <th>Volume</th>
                    <th>Buy Price</th>
                    <th>Price</th>
                    <th>Swap</th>
                    <th>Profit</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($tradeDetais)) {
                foreach ($tradeDetais as $trade) { ?>
                    <tr>
                      <td><?php echo $trade['order_id']; ?></td>
                      <td><?php echo date(DATE_TIME_FORMAT, strtotime($trade['buy_date'])); ?></td>
                      <td><?php echo ($trade['sell_date'] != '0000-00-00 00:00:00')
                                 ? date(DATE_TIME_FORMAT, strtotime($trade['sell_date']))
                                 : '-'; ?></td>
                        <td><?php echo ucfirst($trade['type']); ?></td>
                        <td><?php echo $trade['volume']; ?></td>
                        <td><?php echo $trade['buy_price']; ?></td>
                        <td><?php echo $trade['current_rate']; ?></td>
                        <td><?php echo $trade['swap']; ?></td>
                        <td><?php echo $trade['profit']; ?></td>
                        <td><?php echo $trade['status'] == 1 ? 'Open' : 'Closed'; ?></td>
                    </tr>
            <?php } } else { ?>
                    <tr><td colspan="10" align="center">No Trade Records Found</td></tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>
