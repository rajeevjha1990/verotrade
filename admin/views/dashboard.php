<style>
  .dashboard-card {
    position: relative;
    border: none;
    border-radius: 18px;
    padding: 25px;
    color: #fff;
    overflow: hidden;
    background: linear-gradient(135deg, #667eea, #764ba2);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    transition: all 0.3s ease-in-out;
  }

  .dashboard-card:hover {
    transform: translateY(-6px) scale(1.02);
    box-shadow: 0 12px 28px rgba(0,0,0,0.25);
  }

  .dashboard-card h5 {
    font-size: 1rem;
    font-weight: 500;
    letter-spacing: 0.5px;
    opacity: 0.9;
    margin-bottom: 12px;
  }

  .dashboard-card p {
    font-size: 1.6rem;
    font-weight: bold;
    margin: 0;
  }

</style>

<div class="content">
  <div class="row g-4">

    <div class="col-md-4">
      <div class="card dashboard-card text-center">
        <div class="icon-circle"><i class="fas fa-chart-line"></i></div>
        <h5>Total P/L</h5>
        <p><?php echo number_format($tradesummary['total_profit'], 2); ?></p>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card dashboard-card text-center" style="background:linear-gradient(135deg,#ff6a00,#ee0979);">
        <div class="icon-circle"><i class="fas fa-cubes"></i></div>
        <h5>Total Volume</h5>
        <p><?php echo number_format($tradesummary['total_volume'], 2); ?></p>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card dashboard-card text-center" style="background:linear-gradient(135deg,#11998e,#38ef7d);">
        <div class="icon-circle"><i class="fas fa-random"></i></div>
        <h5>Total Swaps</h5>
        <p><?php echo number_format($tradesummary['total_swaps'], 2); ?></p>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card dashboard-card text-center" style="background:linear-gradient(135deg,#00c6ff,#0072ff);">
        <div class="icon-circle">
          <i class="fas fa-users">
          </i>
        </div>
        <h5>All Users</h5>
        <p><?php echo count($allusers); ?></p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card dashboard-card text-center" style="background:linear-gradient(135deg,#f7971e,#ffd200);">
        <div class="icon-circle"><i class="fas fa-user-check"></i></div>
        <h5>Active Users</h5>
        <p><?php echo count($activeUsers); ?></p>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card dashboard-card text-center" style="background:linear-gradient(135deg,#ff416c,#ff4b2b);">
        <div class="icon-circle"><i class="fas fa-user-slash"></i></div>
        <h5>Blocked Users</h5>
        <p><?php echo count($blockedUsers); ?></p>
      </div>
    </div>

  </div>
</div>
