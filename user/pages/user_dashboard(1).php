 
    <?php   include_once("../includes/header.php");?>

<style>
    .row {
      display: flex;
      gap: 20px;
      justify-content: center;
    }
    @media (max-width: 780px) {
   .row {
      display: block;
     
    }
}
    .dashboard {
        margin-top: 10px;
      flex: 1;
      padding: 20px;
      min-height: 120px;
      border-radius: 15px;
      background: rgba(255, 255, 255, 0.39); 
      color: white;
      backdrop-filter: blur(10px); /* blur background */
      -webkit-backdrop-filter: blur(10px);
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      font-size: 1.2em;
    }
</style>
      <div class="flex justify-center mt-2">
  <h1 class="text-2xl font-bold text-gray-100 bg-black/50 px-6 py-4 rounded-lg shadow-lg backdrop-blur-sm">
    <i class="fa-solid fa-face-smile fa-lg" style="color: #FFD43B;"></i> Welcome, <?= htmlspecialchars($userData['username']); ?>
  </h1>
</div>
 <div class="scrolling-text-container">
            <div class="scrolling-text-inner" style="--marquee-speed: 20s; --direction:scroll-left" role="marquee">
                <div class="scrolling-text">
                    <div class="scrolling-text-item"><a href="#">Software Update v2.4 Available</a></div>
                    <div class="scrolling-text-item"><a href="#">New Python Course Released</a></div>
                    <div class="scrolling-text-item"><a href="#">24/7 Tech Support Available</a></div>
                    <div class="scrolling-text-item"><a href="#">Data Center Maintenance on Oct 15</a></div>
                </div>
                <div class="scrolling-text">
                    <div class="scrolling-text-item"><a href="#">Software Update v2.4 Available</a></div>
                    <div class="scrolling-text-item"><a href="#">New Python Course Released</a></div>
                    <div class="scrolling-text-item"><a href="#">24/7 Tech Support Available</a></div>
                    <div class="scrolling-text-item"><a href="#">Data Center Maintenance on Oct 15</a></div>
                </div>
            </div>
        </div>

        <div class="container">
          <div class="row">
            <div class="col-lg-3 col-sm-12 dashboard">
                <div>My Balance</div>
                <div style="color: yellow;"><i class="fa-solid fa-indian-rupee-sign"></i><?php $balance = $userData['balance']; echo  number_format($balance,2); ?></div>
            </div>
            <div class="col-lg-3 col-sm-12 dashboard ">
              <div>My Trade Value</div>
              <div style="color: yellow;"><i class="fa-solid fa-indian-rupee-sign"></i><?php  echo  number_format(0,2); ?></div>
            </div>
            <div class="col-lg-3 col-sm-12 dashboard ">
             <div>Current Trade Rate</div>
             <div style="color: yellow;"><i class="fa-solid fa-indian-rupee-sign"></i><?php echo  number_format(0,2); ?></div>
            </div>
            <div class="col-lg-3 col-sm-12 dashboard ">
             <div>My Profit</div>
             <div style="color: yellow;"><i class="fa-solid fa-indian-rupee-sign"></i><?php echo  number_format(0,2); ?></div>
            </div>
          </div>

        </div>
  <?php   include_once("../includes/footer.php");?>