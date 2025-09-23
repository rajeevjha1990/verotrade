
<!-- Top Navbar -->
 <style>
    .dropdown-item.active, .dropdown-item:active {
    background-color: rgb(224, 192, 10);
    color: white;
}
.dropdown-menu {
     background-color: rgba(24, 24, 23, 1);
    color: white;
}
.dropdown-item {
    color: white;
}
 </style>
        <nav class="navbar navbar-expand-lg navbar-light bg-dark shadow-sm px-3 mb-4 w-full d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <button class="openbtn me-3" id="sidebarToggle">
                    <i class="fa-solid fa-bars" style="color: #FFD43B;"></i>
                </button>

                <div class="input-container">
                <form class="d-flex" role="search">
                        <input type="text" placeholder="Search..">
                        <i class="fa-solid fa-magnifying-glass fa-xl"  style="color:  #FFD43B;;"></i>
                </form>
                 </div>
            </div>

            <div class="dropdown d-flex">
                <div class="p-3">
                    <?php $balance = $userData['balance'];
                                    $balance=  number_format($balance, 2); ?>
                    <h4 style="color: #FFD43B;">Wallet : $ <?= $balance?></h4>
                </div>
                <span class="p-3"><i class="fa-solid fa-bell fa-xl" style="color: #FFD43B;"></i></span>
                <button class="btn btn-warning dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                   <i class="fa-solid fa-circle-user fa-lg" style="color: #212121;"></i> <?php echo htmlspecialchars($userData['username']); ?>
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item <?= ($current_page == 'profile.php') ? 'active' : '' ?>" href="profile.php"><span class="icon"><i class="fa-solid fa-user"></i></span>
                            <span class="text">Profile</span></a></li>
                            
                    <li><a class="dropdown-item <?= ($current_page == 'change-password.php') ? 'active' : '' ?>" href="change-password.php"><span class="icon"><i class="fa-solid fa-key"></i></span>
                            <span class="text">Change Password</span></a></li>
                    <li><a class="dropdown-item" href="logout.php"> <span class="icon"><i class="fa-solid fa-right-from-bracket"></i></span>
                            <span class="text">Log Out</span></a></li>
                </ul>
            </div>
        </nav>