<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<style>
    .dropdown-container {
        display: none;
        background-color: #262626;
    }
    /* Optional: Style the caret down icon */
    .fa-caret-down {
        float: right;
        padding: 6px;
    }
</style>

<div id="sidebar" class="sidebar">
    <span id="closebtn"><a href="javascript:void(0)" class="closebtn">&times;</a></span>

    <a href="user_dashboard.php" class="<?= ($current_page == 'user_dashboard.php') ? 'active' : '' ?>">
        <span class="icon"><i class="fa-solid fa-table-cells-large"></i></span>
        <span class="text">Dashboard</span>
    </a>

    <a href="price-tracker.php" class="<?= ($current_page == 'price-tracker.php') ? 'active' : '' ?>">
        <span class="icon"><i class="fa-solid fa-chart-simple"></i></span>
        <span class="text">Price Tracker</span>
    </a>

    <a href="portfolio.php" class="<?= ($current_page == 'portfolio.php') ? 'active' : '' ?>">
        <span class="icon"><i class="fa-solid fa-chart-pie"></i></span>
        <span class="text">My Portfolio</span>
    </a>
   <div style="padding: 12px 24px;">
        <button class="dropdown-btn"><span class="icon"><i class="fa-sharp fa-solid fa-sack-dollar fa-lg"></i></span>
            <span class="text-xl">Deposit</span>
            <i class="fa fa-caret-down"></i>
        </button>
        <div class="dropdown-container mt-2">
             <a href="deposit.php" class="<?= ($current_page == 'deposit.php') ? 'active' : '' ?>">
        <span class="icon"><i class="fa-sharp fa-solid fa-sack-dollar"></i></span>
        <span class="text">Deposit</span>
    </a>

            <a href="deposit-list.php" class="<?= ($current_page == 'deposit-list.php') ? 'active' : '' ?>">
        <span class="icon"><i class="fa-sharp fa-solid fa-sack-dollar"></i></span>
        <span class="text">Deposit History</span>
    </a>
        </div>
    </div>

    <a href="trade.php" class="<?= ($current_page == 'trade.php') ? 'active' : '' ?>">
        <span class="icon"><i class="fa-solid fa-circle-dollar-to-slot"></i></span>
        <span class="text">Trade</span>
    </a>
    
    <a href="trade-order.php" class="<?= ($current_page == 'trade-order.php') ? 'active' : '' ?>">
        <span class="icon"><i class="fa-solid fa-boxes-stacked "></i></span>
        <span class="text">Trade Order</span>
    </a>
    
    <a href="trade-history.php" class="<?= ($current_page == 'trade-history.php') ? 'active' : '' ?>">
        <span class="icon"><i class="fa-solid fa-history"></i></span>
        <span class="text">Trade History</span>
    </a>

     <div style="padding: 12px 24px;">
        <button class="dropdown-btn"><span class="icon"><i class="fa-solid fa-hand-holding-dollar fa-lg"></i></span>
            <span class="text-xl">Withdraw</span>
            <i class="fa fa-caret-down"></i>
        </button>
        <div class="dropdown-container mt-2">
            <a href="withdraw.php" class="<?= ($current_page == 'withdraw.php') ? 'active' : '' ?>">
                <span class="icon"><i class="fa-solid fa-hand-holding-dollar"></i></span>
                <span class="text">Withdraw</span>
            </a>
            <a href="withdraw-list.php" class="<?= ($current_page == 'withdraw-list.php') ? 'active' : '' ?>">
                <span class="icon"><i class="fa-solid fa-hand-holding-dollar"></i></span>
                <span class="text">Withdraw History</span>
            </a>
        </div>
    </div>

    <a href="transactions.php" class="<?= ($current_page == 'transactions.php') ? 'active' : '' ?>">
        <span class="icon"><i class="fa-solid fa-clipboard-list"></i></span>
        <span class="text">Transaction</span>
    </a>
     <div style="padding: 12px 24px;">
        <button class="dropdown-btn"><span class="icon"><i class="fa-solid fa-envelope fa-lg"></i></span>
            <span class="text-xl">Support</span>
            <i class="fa fa-caret-down"></i>
        </button>
        <div class="dropdown-container mt-2">
            <a href="support.php" class="<?= ($current_page == 'support.php') ? 'active' : '' ?>">
                <span class="icon"><i class="fa-solid fa-envelope"></i></span>
                <span class="text">Support Form</span>
                </a>

            <a href="support-ticket.php" class="<?= ($current_page == 'support-ticket.php') ? 'active' : '' ?>">
                <span class="icon"><i class="fa-solid fa-ticket"></i></span>
                <span class="text">Support Ticket</span>
                </a>
        </div>
    </div>
     <a href="reffer.php" class="<?= ($current_page == 'reffer.php') ? 'active' : '' ?>">
        <span class="icon"><i class="fa-solid fa-share-from-square"></i></span>
        <span class="text">Refferal</span>
    </a>
     <a href="logout.php">
        <span class="icon"><i class="fa-solid fa-right-from-bracket"></i></span>
        <span class="text">Log Out</span>
    </a>
</div>
<script>
    /* Loop through all dropdown buttons to toggle between hiding and showing its dropdown content - This allows the user to have multiple dropdowns without any conflict */
    var dropdown = document.getElementsByClassName("dropdown-btn");
    var i;

    for (i = 0; i < dropdown.length; i++) {
        dropdown[i].addEventListener("click", function() {
            this.classList.toggle("active");
            var dropdownContent = this.nextElementSibling;
            if (dropdownContent.style.display === "block") {
                dropdownContent.style.display = "none";
            } else {
                dropdownContent.style.display = "block";
            }
        });
    }
</script>