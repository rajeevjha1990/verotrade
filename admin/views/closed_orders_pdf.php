<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Trade Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: center; }
        th { background: #f2f2f2; }
        tfoot td { font-weight: bold; background: #f1f1f1; }
        h2 { text-align: center; color: #007bff; }
    </style>
</head>
<body>
    <h2>Closed Trade Report</h2>
    <p>Generated on: <?= date("d M Y H:i") ?></p>

    <?php
    // Initialize totals
    $totalVolume = 0;
    $totalSwap   = 0;
    $totalProfit = 0;

    if (!empty($tradeOrders) && is_array($tradeOrders)) {
        foreach ($tradeOrders as $row) {
            $totalVolume += (float)$row["volume"];
            $totalSwap   += (float)$row["swap"];
            $totalProfit += (float)$row["trade_profit"];
        }
    }
    ?>

    <table>
        <thead>
            <tr>
                <th>OID</th>
                <th>UID</th>
                <th>BDate</th>
                <th>Volume</th>
                <th>BPrice</th>
                <th>Stop Loss</th>
                <th>Trade Profit</th>
                <th>Swap</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($tradeOrders) && is_array($tradeOrders)) {
                foreach ($tradeOrders as $row) { ?>
                    <tr>
                        <td><?= $row["order_id"] ?></td>
                        <td><?= $row["user_id"] ?></td>
                        <td><?= $row["buy_date"] ?></td>
                        <td><?= number_format($row["volume"], 2) ?></td>
                        <td><?= number_format($row["buy_price"], 2) ?></td>
                        <td><?= number_format($row["stop_loss"], 2) ?></td>
                        <td><?= number_format($row["trade_profit"], 2) ?></td>
                        <td><?= number_format($row["swap"], 2) ?></td>
                        <td><?= ($row["status"] == 1 ? "Open" : "Closed") ?></td>
                    </tr>
            <?php }} else { ?>
                <tr><td colspan="9">No trade records found</td></tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" align="right">Total:</td>
                <td><?= number_format($totalVolume, 2) ?></td>
                <td></td>
                <td></td>
                <td><?= number_format($totalProfit, 2) ?></td>
                <td><?= number_format($totalSwap, 2) ?></td>
                <td></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
