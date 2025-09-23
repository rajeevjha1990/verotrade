<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Wallet Update</title>
</head>
<body>
  <div class="container mt-5">
    <div class="content">
      <h2>Admin Wallet Adjustment</h2>
      <?php if (!empty($errors)){ ?>
        <div class="alert alert-danger mb-3">
          <ul class="mb-0">
            <?php foreach ($errors as $err){ ?>
              <li><?php echo htmlspecialchars($err); ?></li>
            <?php } ?>
          </ul>
        </div>
      <?php } ?>
      <?php if (!empty($success)){ ?>
        <div class="alert alert-success">
          <?php echo htmlspecialchars($success); ?>
        </div>
      <?php } ?>

      <!-- Form -->
      <form method="post" action="index.php?action=walletupdate">
        <div class="row g-3">
          <!-- Searchable User Dropdown -->
          <div class="col-md-12">
            <label for="user" class="form-label">User</label>
            <select name="user" id="user" class="form-control select2">
              <option value="">-- Select a user --</option>
              <?php foreach ($users as $user){ ?>
                <option value="<?php echo $user['userid']; ?>">
                  <?php echo htmlspecialchars($user['username'].'-'.$user['userid']); ?>
                </option>
              <?php } ?>
            </select>
          </div>
          <div class="col-md-4">
            <label for="type" class="form-label">Type</label>
            <select name="type" id="type" class="form-control" required>
              <option value="">-- Select type --</option>
              <option value="credit">Credit</option>
              <option value="debit">Debit</option>
              <option value="refund">Refund</option>
              <option value="cashback">Cashback</option>
              <option value="adjustment">Adjustment</option>
            </select>
          </div>
          <!-- Amount Input -->
          <div class="col-md-4">
            <label for="amount" class="form-label">Amount</label>
            <input type="number" name="amount" id="amount" class="form-control" step="0.01" required />
          </div>
          <!-- Payment Mode Input (Text) -->
          <div class="col-md-4">
            <label for="payment_mode" class="form-label">Payment Mode</label>
            <select name="payment_mode" id="payment_mode" class="form-control" required>
              <option value="">-- Select Mode --</option>
              <option value="cash">Cash</option>
              <option value="card">Card</option>
              <option value="upi">UPI</option>
              <option value="netbanking">Net Banking</option>
              <option value="wallet">Wallet</option>
            </select>
          </div>
          <!-- Remark Input -->
          <div class="col-md-12">
            <label for="remark" class="form-label">Remark</label>
            <textarea name="remark" id="remark" class="form-control"></textarea>
          </div>
          <!-- <div class="col-md-12 mt-2">
          <label class="form-label">Wallet Balance</label>
          <input type="text" id="wallet_balance" class="form-control" readonly value="0.00" />
        </div> -->
          <div class="mb-3 text-end">
            <h4>Wallet Balance: <b id="wallet_balance">0 Rs</b></h4>
          </div>

          <div class="col-12 text-center mt-3">
            <button type="submit" class="btn btn-primary w-100">Save</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
