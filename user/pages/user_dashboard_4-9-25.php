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
      background: rgba(140, 136, 136, 0.54); 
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
       <?php if ($dbcon->countRows("slide_notification", "`status`=1") > 0) {
          foreach ($dbcon->fetch("slide_notification", "`status`=1", "id", "DESC") as $fetchdata) { ?>
           <div class="scrolling-text-item"><a href="<?php echo  $fetchdata['link'] ?: '#' ?>"><?= $fetchdata['notification'] ?></a></div>
         <?php }
        } else { ?>
         <div class="scrolling-text-item"><a href="#">No New Notice</a></div>
         <div class="scrolling-text-item"><a href="#">No New Notice</a></div>
         <div class="scrolling-text-item"><a href="#">No New Notice</a></div>
         <div class="scrolling-text-item"><a href="#">No New Notice</a></div>
       <?php } ?>
     </div>
     <div class="scrolling-text">
       <?php if ($dbcon->countRows("slide_notification",  "`status`=1") > 0) {
          foreach ($dbcon->fetch("slide_notification", "`status`=1", "id", "DESC") as $fetchdata) { ?>
           <div class="scrolling-text-item"><a href="<?php echo  $fetchdata['link'] ?: '#' ?>"><?= $fetchdata['notification'] ?></a></div>
         <?php }
        } else { ?>
         <div class="scrolling-text-item"><a href="#">No New Notice</a></div>
         <div class="scrolling-text-item"><a href="#">No New Notice</a></div>
         <div class="scrolling-text-item"><a href="#">No New Notice</a></div>
         <div class="scrolling-text-item"><a href="#">No New Notice</a></div>
       <?php } ?>
     </div>
   </div>
 </div>
        <div class="container">
          <div class="row">
            <div class="col-lg-3 col-sm-12 dashboard">
                <div>My Balance</div>
                <div style="color: yellow;"><i class="fa-solid fa-dollar-sign"></i><?php $balance = $userData['balance']; echo  number_format($balance,2); ?></div>
            </div>
            <div class="col-lg-3 col-sm-12 dashboard ">
              <div>My Trade Value</div>
              <div style="color: yellow;"><i class="fa-solid fa-dollar-sign"></i></i><?php  echo  number_format(0,2); ?></div>
            </div>
            <div class="col-lg-3 col-sm-12 dashboard ">
             <div>My Profit</div>
             <div style="color: yellow;"><i class="fa-solid fa-dollar-sign"></i><?php echo  number_format(0,2); ?></div>
            </div>
            

            <div class="col-lg-3 col-sm-12 dashboard ">
              <div class="dashboard-card gradient-one gradient-two" style="margin-top: 0px;">
                <div class="dashboard-card__top">
                    <p class="dashboard-card__title mb-0"> 
                      <h6 class="account-item__title fs-4">Current Trade Rate</h6>  
                    </p>
                </div>
                
                <h2 class="dashboard-card__gold fs-2 mt-3 fw-4"><span id="CurrentTrade"></span> <span>USD</span>
                </h2>
                 <p class="dashboard-card__desc">
                    <span class="goldTotalAmount"></span>
                    <span class="fs-4 percentChangeBadge" style="color: #08ff0cff; font-weight:700;"><i> Buy $</i>
                        <span id="BuyTrade"></span> USD
                    </span>
                    
                 </p>
                </h2>
                <p class="dashboard-card__desc">
                   <span class="goldTotalAmount"></span>
                   <span class=" fs-4 percentChangeBadge" style="color: #fc0400ff; font-weight:700;"><i>Sale $</i>
                        <span id="SaleTrade"></span> USD
                    </span>
                </p>
              </div>
            </div> 


          </div>
        </div>

        <!-- <div class="container mt-4">
  <div class="row">
    <div class="col-lg-12 col-sm-12 dashboard">
      <div id="api_data">
        <-- Data will be loaded here --
      </div>
    </div>
  </div>
</div> -->


        <div class="container mt-4">
          <div class="row">
            <div class="col-lg-12 col-sm-12">
                <div>
                <?php  include('price-tracker.php') ?>
                </div>
            </div>
          </div>
        </div>
    

  <?php   include_once("../includes/footer.php");?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function() {
    $.ajax({
        url: 'api1.php',     
        type: 'GET',          
        dataType: 'json',      
        success: function(response) {
            // Assuming response is an array of objects
            var html = '<ul>';
            $.each(response, function(index, item) {
                html += '<li>' + item.name + ' - ' + item.value + '</li>';
                // Replace 'name' and 'value' with your actual JSON keys
            });
            html += '</ul>';

            $('#api_data').html(html);  // Inject into the div
        },
        error: function(xhr, status, error) {
            $('#api_data').html('<p>Error fetching data.</p>');
            console.error("Error:", error);
        }
    });
});
</script>


