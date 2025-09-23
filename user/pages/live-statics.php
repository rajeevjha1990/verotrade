<!--- live data --->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #f4f4f4; }
        .profit { background: #d4edda; color: #155724; }   /* green */
        .loss   { background: #f8d7da; color: #721c24; }   /* red */
        .neutral{ background: #e2e3e5; color: #383d41; }   /* gray */
        .totals { font-weight: bold; background: #f0f0f0; }
    </style>
    
<div class="container mt-4">
  <div class="row">
    <div class="col-lg-12 col-sm-12">
      <div>
          <div class="dashboard-body__top justify-content-between">
      <h3 class="dashboard-body__title mb-3 d-flex gap-3 ">
          <span class="dashboard-body__title-icon">
                  <img src="https://veroninvestment.in/assets/templates/basic/images/icons/30.png" alt="image">
          </span>
          <span class="dashboard-body__title-text text-white fs-3">
              Live Statics on Open Trade
          </span>
      </h3>
    </div>
        <table id="tradeTable">
          <thead>
            <tr>
              <th>Trade ID</th>
              <th>User</th>
              <th>Type</th>
              <th>Volume</th>
              <th>Buy Price</th>
              <th>Current Price</th>
              <th>Swap Charge</th>
              <th>Commission</th>
              <th>Profit</th>
              <th>Net Credit</th>
            </tr>
          </thead>
          <tbody>
          </tbody>
          <tfoot>
            <tr class="totals">
              <td colspan="3">TOTAL</td>
              <td id="totalVolume">0</td>
              <td>-</td>
              <td>-</td>
              <td id="totalSwap">0</td>
              <td id="totalCommission">0</td>
              <td id="totalProfit">0</td>
              <td id="totalNetCredit">0</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>
<script>
function formatNum(val) {
    if (isNaN(val)) return "0.00";
    return parseFloat(val).toFixed(2);
}

function loadTrades() {
    console.log("🔄 Fetching trades...");
    $.getJSON("viewTradesData.php", function(data) {
        console.log("✅ Raw response:", data);

        if (!data) {
            console.error("❌ No data returned");
            return;
        }
        if (data.status !== "success") {
            console.error("❌ API error:", data.message);
            return;
        }
        if (!data.trades || data.trades.length === 0) {
            console.warn("⚠️ No open trades found");
            $("#tradeTable tbody").html("<tr><td colspan='10'>No open trades</td></tr>");
            return;
        }

        $("#bid").text(formatNum(data.bid));
        $("#ask").text(formatNum(data.ask));

        let rows = "";
        let totalVolume = 0, totalSwap = 0, totalCommission = 0, totalProfit = 0, totalNetCredit = 0;

        data.trades.forEach(trade => {
            console.log("📊 Processing trade:", trade);

            let profitVal = parseFloat(trade.profit);
            let rowClass = "neutral";
            if (profitVal > 0) rowClass = "profit";
            else if (profitVal < 0) rowClass = "loss";

            rows += `
            <tr class="${rowClass}">
                <td>${trade.trade_id}</td>
                <td>${trade.user_id}</td>
                <td>${trade.type.toUpperCase()}</td>
                <td>${trade.volume}</td>
                <td>${formatNum(trade.buy_price)}</td>
                <td>${formatNum(trade.current_price)}</td>
                <td>${formatNum(trade.swap_charge)}</td>
                <td>${formatNum(trade.commission)}</td>
                <td>${formatNum(trade.profit)}</td>
                <td>${formatNum(trade.net_credit)}</td>
            </tr>`;

            totalVolume += parseFloat(trade.volume);
            totalSwap += parseFloat(trade.swap_charge);
            totalCommission += parseFloat(trade.commission);
            totalProfit += profitVal;
            totalNetCredit += parseFloat(trade.net_credit);
        });

        $("#tradeTable tbody").html(rows);

        // Totals
        $("#totalVolume").text(totalVolume.toFixed(2));
        $("#totalSwap").text(totalSwap.toFixed(2));
        $("#totalCommission").text(totalCommission.toFixed(2));
        $("#totalProfit").text(totalProfit.toFixed(2));
        $("#totalNetCredit").text(totalNetCredit.toFixed(2));

        console.log("✅ Table updated with", data.trades.length, "trades");
    }).fail(function(xhr, status, err) {
        console.error("❌ AJAX Error:", status, err);
        console.error("Response text:", xhr.responseText);
    });
}

// Run now + every 5s
loadTrades();
setInterval(loadTrades, 5000);
</script>
<!----------->