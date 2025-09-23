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

<body>

    <div class="dashboard-body">
      <div class="dashboard-body__top justify-content-between">
      <h3 class="dashboard-body__title mb-3 d-flex gap-3 ">
          <span class="dashboard-body__title-icon">
                  <img src="https://veroninvestment.in/assets/templates/basic/images/icons/30.png" alt="image">
          </span>
          <span class="dashboard-body__title-text text-white fs-3">
              Price Tracker
          </span>
      </h3>
    </div>


     <div class="container">
          <div class="row">
            <div class="col-lg-12 col-sm-12 dashboard">

              <div class="container" style="height: 600px;">
                <!-- TradingView Widget BEGIN -->
                <div class="tradingview-widget-container" style="height:100%; width:100%;">
                    <div class="tradingview-widget-container__widget" style="height:calc(100% - 32px);width:100%"></div>
                
                    <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-advanced-chart.js" async>
                      {
                      "allow_symbol_change": false,
                      "calendar": false,
                      "details": true,
                      "hide_side_toolbar": true,
                      "hide_top_toolbar": false,
                      "hide_legend": true,
                      "hide_volume": false,
                      "hotlist": false,
                      "interval": "D",
                      "locale": "en",
                      "save_image": false,
                      "style": "1",
                      "symbol": "OANDA:XAUUSD",
                      "theme": "dark",
                      "timezone": "Etc/UTC",
                      "backgroundColor": "rgba(46, 46, 46, 1)",
                      "gridColor": "rgba(242, 242, 242, 0.06)",
                      "watchlist": [],
                      "withdateranges": false,
                      "compareSymbols": [],
                      "studies": [],
                      "autosize": true
                    }
                    </script>
                  </div>
                  <!-- TradingView Widget END -->
              </div>

            </div>
          </div>
        </div>
   
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <!-- <script src="https://veroninvestment.in/assets/global/js/jquery-3.7.1.min.js"></script>
    <script src="https://veroninvestment.in/assets/global/js/bootstrap.bundle.min.js"></script>

    <-- Slick JS -->
    <!-- <script src="https://veroninvestment.in/assets/templates/basic/js/slick.min.js"></script> -->
    <!-- Swiper JS --
    <script src="https://veroninvestment.in/assets/templates/basic/js/swiper.min.js"></script>
    <-- Nice Select JS --
    <script src="https://veroninvestment.in/assets/templates/basic/js/jquery.nice-select.js"></script>
    <-- Apex Chart JS --
    <script src="https://veroninvestment.in/assets/global/js/apexcharts.min.js"></script>
    <script src="https://veroninvestment.in/assets/templates/basic/js/main.js"></script>
     <-- gold api  JS --
    <script src="https://veroninvestment.in/assets/templates/basic/js/axuusd_data_live.js"></script>

    
    
<link href="https://veroninvestment.in/assets/global/css/iziToast.min.css" rel="stylesheet">
<link href="https://veroninvestment.in/assets/global/css/iziToast_custom.css" rel="stylesheet">
<script src="https://veroninvestment.in/assets/global/js/iziToast.min.js"></script> -->
<!-- 
<script>
    "use strict";
    const colors = {
        success: '#28c76f',
        error: '#eb2222',
        warning: '#ff9f43',
        info: '#1e9ff2',
    }

    const icons = {
        success: 'fas fa-check-circle',
        error: 'fas fa-times-circle',
        warning: 'fas fa-exclamation-triangle',
        info: 'fas fa-exclamation-circle',
    }

    const notifications = [];
    const errors = [];


    const triggerToaster = (status, message) => {
        iziToast[status]({
            title: status.charAt(0).toUpperCase() + status.slice(1),
            message: message,
            position: "topRight",
            backgroundColor: '#fff',
            icon: icons[status],
            iconColor: colors[status],
            progressBarColor: colors[status],
            titleSize: '1rem',
            messageSize: '1rem',
            titleColor: '#474747',
            messageColor: '#a2a2a2',
            transitionIn: 'obunceInLeft'
        });
    }

    if (notifications.length) {
        notifications.forEach(element => {
            triggerToaster(element[0], element[1]);
        });
    }

    if (errors.length) {
        errors.forEach(error => {
            triggerToaster('error', error);
        });
    }

    function notify(status, message) {
        if (typeof message == 'string') {
            triggerToaster(status, message);
        } else {
            $.each(message, (i, val) => triggerToaster(status, val));
        }
    }
</script>

        
<script>
  (function($) {

      "use strict";

      let category = `1`;
      let days = 0;

      $('[name="days"]').on('change', function() {
          days = $(this).val();
          updateChart();
      }).change();

      $('.categoryBtn').on('click', function() {
          category = $(this).data('category');
          $('.categoryBtn').removeClass('active');
          $(this).addClass('active');
          updateChart();
      });

  function updateChart() {
      $.get("https://veroninvestment.in/user/price-tracker", {
          category,
          days
      }, function(response) {
          let percentChange = response.percent_change;
          let priceChange = response.price_change;

          $('.percentChange').text(parseFloat(percentChange).toFixed(2));
          $('.priceChange').text(Math.abs(parseFloat(priceChange).toFixed(2)));

          if (percentChange > 0) {
              $('.positive').removeClass('d-none');
              $('.negative').addClass('d-none');
          } else {
              $('.positive').addClass('d-none');
              $('.negative').removeClass('d-none');
          }

          if (percentChange === null) {
              $('.positive').addClass('d-none');
              $('.negative').addClass('d-none');
          }

          chart.updateOptions({
              series: [{
                  name: 'Gold Price',
                  data: response.prices.map(price => price.price)
              }],
              xaxis: {
                  categories: response.prices.map(price => price.date)
              }
          });
      });
  }

  let baseColor = `#ffb22e`;
  let secondaryColor = `#ffde4d`;

  var options = {
      series: [{
          name: 'Gold Price',
          data: []                }],
      colors: [baseColor],
      fill: {
          type: 'gradient',
          gradient: {
              type: 'vertical',
              shade: 'light',
              gradientToColors: [secondaryColor],
              stops: [0, 100]
          }
      },

          chart: {
              height: 256,
              type: 'area',
              toolbar: {
                  show: false
              }
          },
          dataLabels: {
              enabled: false
          },
          stroke: {
              curve: 'smooth'
          },
          xaxis: {
              type: 'datetime',
              categories: [],
              labels: {
                  style: {
                      colors: '#fff',
                  }
              }
          },
          yaxis: {
              labels: {
                  style: {
                      colors: '#fff',
                  }
              }
          },
          tooltip: {
              x: {
                  format: 'dd/MM/yy'
              },
              theme: 'dark',
          },
      };

      var chart = new ApexCharts(document.querySelector("#apex_chart_three"), options);
      chart.render();

    })(jQuery);
</script>

<script>
    (function($) {
        "use strict";

        $('.navbar-search-field').on('input', function() {
            var search = $(this).val().toLowerCase();
            var search_result_pane = $('.search-list');
            $(search_result_pane).html('');
            if (search.length == 0) {
                $('.search-list').addClass('d-none');
                return;
            }
            $('.search-list').removeClass('d-none');

            // search
            var match = $('.sidebar-menu-list__item .text, .user-info-dropdown__item .text').filter(function(idx, elem) {
                return $(elem).text().trim().toLowerCase().indexOf(search) >= 0 ? elem : null;
            }).sort();


            // search not found
            if (match.length == 0) {
                $(search_result_pane).append('<li class="text-muted pl-5">No search result found.</li>');
                return;
            }

            // search found
            match.each(function(idx, elem) {
                var item_url = $(elem).closest('a').attr('href');
                var item_text = $(elem).text().trim();
                $(search_result_pane).append(`
                        <li>
                            <a href="${item_url}" class="fw-bold text-color--3 d-block">${item_text}</a>
                        </li>
                    `);
            });

        });

        // color

        var len = 0;
        var clickLink = 0;
        var search = null;
        var process = false;
        $('#searchInput').on('keydown', function(e) {
            var length = $('.search-list li').length;
                            
            if (search != $(this).val() && process) {
                len = 0;
                clickLink = 0;
                $(`.search-list li:eq(${len}) a`).focus();
                $(`#searchInput`).focus();
            }
            //Down
            if (e.keyCode == 40 && length) {
                process = true;
                var contra = false;
                if (len < clickLink && clickLink < length) {
                    len += 2;
                }
                $(`.search-list li[class="bg--dark"]`).removeClass('bg--dark');
                $(`.search-list li a[class="text--white"]`).removeClass('text--white');
                $(`.search-list li:eq(${len}) a`).focus().addClass('text--white');
                $(`.search-list li:eq(${len})`).addClass('bg--dark');
                $(`#searchInput`).focus();
                clickLink = len;
                if (!$(`.search-list li:eq(${clickLink}) a`).length) {
                    $(`.search-list li:eq(${len})`).addClass('text--white');
                }
                len += 1;
                if (length == Math.abs(clickLink)) {
                    len = 0;
                }
            }
            //Up
            else if (e.keyCode == 38 && length) {
                process = true;
                if (len > clickLink && len != 0) {
                    len -= 2;
                }
                $(`.search-list li[class="bg--dark"]`).removeClass('bg--dark');
                $(`.search-list li a[class="text--white"]`).removeClass('text--white');
                $(`.search-list li:eq(${len}) a`).focus().addClass('text--white');
                $(`.search-list li:eq(${len})`).addClass('bg--dark');
                $(`#searchInput`).focus();
                clickLink = len;
                if (!$(`.search-list li:eq(${clickLink}) a`).length) {
                    $(`.search-list li:eq(${len})`).addClass('text--white');
                }
                len -= 1;
                if (length == Math.abs(clickLink)) {
                    len = 0;
                }
            }
            //Enter
            else if (e.keyCode == 13) {
                e.preventDefault();
                if ($(`.search-list li:eq(${clickLink}) a`).length && process) {
                    $(`.search-list li:eq(${clickLink}) a`)[0].click();
                }
            }
            //Retry
            else if (e.keyCode == 8) {
                len = 0;
                clickLink = 0;
                $(`.search-list li:eq(${len}) a`).focus();
                $(`#searchInput`).focus();
            }
            search = $(this).val();
        });

    })(jQuery);
</script>

<script>
    (function($) {
        "use strict";
        $(".langSel").on("change", function() {
            window.location.href = "https://veroninvestment.in/change/" + $(this).val();
        });

        $('.policy').on('click', function() {
            $.get('https://veroninvestment.in/cookie/accept', function(response) {
                $('.cookies-card').addClass('d-none');
            });
        });

        setTimeout(function() {
            $('.cookies-card').removeClass('hide')
        }, 2000);

        var inputElements = $('[type=text],select,textarea,password');
        $.each(inputElements, function(index, element) {                
            element = $(element);
            element.closest('.form-group').find('label').attr('for', element.attr('name'));
            element.attr('id', element.attr('name'))
        });

        $.each($('input, select, textarea'), function(i, element) {
            var elementType = $(element);
            if (elementType.attr('type') != 'checkbox') {
                if (element.hasAttribute('required')) {
                    $(element).closest('.form-group').find('label').addClass('required');
                }
            }

        });

        $('.showFilterBtn').on('click',function(){
            $('.responsive-filter-card').slideToggle();
        });


        Array.from(document.querySelectorAll('table')).forEach(table => {
            let heading = table.querySelectorAll('thead tr th');
            Array.from(table.querySelectorAll('tbody tr')).forEach((row) => {
                Array.from(row.querySelectorAll('td')).forEach((colum, i) => {
                    colum.setAttribute('data-label', heading[i].innerText)
                });
            });
        });


        let disableSubmission = false;
        $('.disableSubmission').on('submit', function(e) {
            if (disableSubmission) {
                e.preventDefault()
            } else {
                disableSubmission = true;
            }
        });

    })(jQuery);
</script>

</body>

</html> -->


<?php   include_once("../includes/footer.php");?>