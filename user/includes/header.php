<?php
include_once("../common/application-top.php");
if (!empty($_SESSION['user_id'])) {
    $userData = $dbcon->fetchSingle("`user`", "`userid`='$_SESSION[user_id]'");
} else {
    header('location:login.php');
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">


<head>
    
    

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veron Invest</title>
    <!-- style  -->
    <link rel="stylesheet" href="../assets/css/style.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">
    
    <script src="../../api_config/xausd_livedata.js"></script>  
    
</head>
<style>
.page-loader{
        width: 100%;
    height: 100vh;
    z-index: 1000;
    position: absolute;
    background-color: #1e1e1dff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      overflow: hidden;
}
 /* From Uiverse.io by 00Kubi */ 
.loader {
  width: 48px;
  height: 48px;
  margin: auto;
  position: relative;
}

.loader:before {
  content: '';
  width: 48px;
  height: 5px;
  background: #FFD700;
  position: absolute;
  top: 60px;
  left: 0;
  border-radius: 50%;
  animation: shadow324 0.5s linear infinite;
}

.loader:after {
  content: '';
  width: 100%;
  height: 100%;
  background: #FFD700;
  position: absolute;
  top: 0;
  left: 0;
  border-radius: 50%;
  animation: jump7456 0.5s linear infinite;
}

@keyframes jump7456 {
  15% {
    border-bottom-right-radius: 50%;
  }

  25% {
    transform: translateY(9px) rotate(22.5deg);
  }

  50% {
    transform: translateY(18px) scale(1, .9) rotate(45deg);
    border-bottom-right-radius: 40px;
  }

  75% {
    transform: translateY(9px) rotate(67.5deg);
  }

  100% {
    transform: translateY(0) rotate(90deg);
  }
}

@keyframes shadow324 {

  0%,
    100% {
    transform: scale(1, 1);
  }

  50% {
    transform: scale(1.2, 1);
  }
}
</style>
<div class="page-loader">
    <div class="loader">
    
  </div>
</div>
<body style="background-color: #2d2310ff;">

    <!-- Sidebar -->
   <?php   include_once("../includes/sidebar.php");?>

    <!-- Main Content -->
    <div id="main">
      <?php   include_once("../includes/navbar.php");?>
 <!-- Page Content -->
        
            
            