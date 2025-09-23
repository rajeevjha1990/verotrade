<div class="content">
  <h2>Ex Server Update</h2>
<?php if (!empty($errors)) { ?>
    <div style="color:red; margin-bottom:15px;">
        <ul>
            <?php foreach ($errors as $err): ?>
                <li><?php echo $err; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php } ?>

<?php if (!empty($success)){ ?>
    <div class="alert alert-success">
        <?php echo htmlspecialchars($success); ?>
    </div>
<?php } ?>
  <form method="post" action="index.php?action=serverUpdate">
    <div class="row g-3">
      <!-- Type -->
            <!-- Symbol -->
            <div class="col-md-3">
              <label for="symbol">Order ID</label>
              <input type="text" name="orderid" id="orderid" class="form-control">
            </div>

      <div class="col-md-3">
        <label for="type">Type</label>
        <select name="type" id="type" class="form-control">
          <option value="Purchase">Purchase</option>
          <option value="sale">Sale</option>
        </select>
      </div>

      <!-- Size -->
      <div class="col-md-3">
        <label for="size">Size</label>
        <input step="any" type="number" name="size" id="size" class="form-control">
      </div>

      <!-- Price One -->
      <div class="col-md-3">
        <label for="purchase_price">Purchase Price</label>
        <input step="any" type="number" name="purchase_price" id="purchase_price" class="form-control">
      </div>

      <!-- S/L -->
      <div class="col-md-4">
        <label for="sl">S/L</label>
        <input type="text" name="sl" id="sl" class="form-control">
      </div>

      <!-- T/P -->
      <div class="col-md-4">
        <label for="tp">T/P</label>
        <input type="text" name="tp" id="tp" class="form-control">
      </div>

      <!-- Price Two -->
            <div class="col-md-4">
        <label for="sale_price">Sale Price</label>
        <input type="number" step="any" name="sale_price" id="sale_price" class="form-control">
      </div>

      <!-- Commission -->
      <div class="col-md-4">
        <label for="commission">Commission</label>
        <input step="any" type="number" name="commission" id="commission" class="form-control">
      </div>

      <!-- Swap -->
          <div class="col-md-4">
        <label for="swap">Swap</label>
        <input type="number" step="any" name="swap" id="swap" class="form-control">
      </div>

      <!-- Profit -->
      <div class="col-md-4">
        <label for="profitloss">Profit/Loss</label>
        <input type="number" step="any" name="profitloss" id="profitloss" class="form-control">
        <input type="hidden" step="any" name="netProfit" id="netProfitInput">
      </div>
    </div>

    <div class="mb-3 text-end">
      <h4>Net Profit / Loss: <b id="netProfitDisplay">0 Rs</b></h4>
    </div>


    <div class="col-12 text-center mt-3">
        <button type="submit" class="btn btn-primary w-100">Save</button>
    </div>
  </form>
</div>
<script>
const purchasePrice = document.getElementById('purchase_price');
const salePrice = document.getElementById('sale_price');
const swap = document.getElementById('swap');
const profitloss = document.getElementById('profitloss');
const netProfitInput = document.getElementById('netProfitInput');
const netProfitDisplay = document.getElementById('netProfitDisplay');

function calculateProfit() {
  const p1 = parseFloat(purchasePrice.value) || 0;
  const p2 = parseFloat(salePrice.value) || 0;
  const s = parseFloat(swap.value) || 0;

  // Net Profit includes swap fully
  const net = p2 ? (p2 - p1) + s : s; // if sale price empty, net = swap

  profitloss.value = net.toFixed(2);

  // update hidden input for submit
  netProfitInput.value = net.toFixed(2);
  netProfitDisplay.textContent = net.toFixed(2) + " Rs";

  // color coding
  if (net > 0) {
    netProfitDisplay.style.color = 'green';
  } else if (net < 0) {
    netProfitDisplay.style.color = 'red';
  } else {
    netProfitDisplay.style.color = 'black';
  }
}

[purchasePrice, salePrice, swap].forEach(input => {
  input.addEventListener('input', calculateProfit);
});

</script>
