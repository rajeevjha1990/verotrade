
<?php include_once ("../common/application-top.php");?>


<?php   include_once("../includes/header.php");?>

<?php 


$messageStatus = "";

if ($_SERVER['REQUEST_METHOD'] === "POST" && (
        (isset($_POST['message']) && trim($_POST['message']) !== '') ||
        (isset($_FILES['upload']) && $_FILES['upload']['error'] === 0)
    )
){

    $message = trim(mysqli_real_escape_string($dbcon->conn, $_POST['message']));

    $imagePath = '';

    if (isset($_FILES['upload']) && $_FILES['upload']['error'] === 0) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        $fileType = mime_content_type($_FILES['upload']['tmp_name']);

        if (!in_array($fileType, $allowedTypes)) {
            $messageStatus = "<div class='alert alert-danger'>❌ Please select a JPEG, PNG, or JPG image.</div>";
            echo "<script>alert('Please select a JPEG, PNG, or JPG image.'); window.location.href = '{$_SERVER['HTTP_REFERER']}';</script>";
            exit;
        }

        $uploadDir = '../upload/support_image/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = basename($_FILES['upload']['name']);
        $filePath = $uploadDir . $fileName;

        if (!file_exists($filePath)) {
            if (move_uploaded_file($_FILES['upload']['tmp_name'], $filePath)) {
                $imagePath = '../upload/support_image/' . $fileName;
            } else {
                $imagePath = 'n';
            }
        } else {
            $imagePath = 'n';
        }
    }

    $userid = $_SESSION['user_id'];
    // echo $userid;exit;
    $tid = 'TKT' . (time() + 1);

    $data = "
    `user_id` = '{$userid}',
    `tkt_id`  = '{$tid}',
    `message`='{$message}',
    `image` = '{$imagePath}',
    `status`    ='1'
    ";

    if ($imagePath !== 'n') {
        
         $insertId = $dbcon->insertSet("`support`", $data);

        if ($insertId) {
          
                $messageStatus = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                ✅ Support message  is sent successfully! Your Ticket id is '$tid'.
                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                </div>";
        } else {
           
            $messageStatus = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                ❌ Failed to send message.
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>";
        }
    
//     } else {
//        $messageStatus = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
//     ❌ This image or template already exists.
//     <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
// </div>";

    }

}
?>


<style>


  .content {
    padding: 10px 20px;
  }

  .container {
      flex: 1;
    padding: 5px;
    border-radius: 20px;
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
    font-size: 1em;
    width: 60%;
  }



  h2.card-inside-title {
    font-size: 1.1rem;
    margin: 15px 0 10px;
    color: #fff;
  }

  .form-control {
    width: 100%;
    padding: 12px 15px;
    border: none;
    border-radius: 10px;
    font-size: 1em;
    margin-bottom: 20px;
    background-color: rgba(255, 255, 255, 0.95);
    color: #333;
    box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
  }

  .form-control:focus {
    outline: none;
    box-shadow: 0 0 5px #15aabf;
  }

  .btn-hover {
    padding: 12px 25px;
    border: none;
    border-radius: 8px;
    background-color: #eab114ff;
    color: white;
    font-size: 1em;
    cursor: pointer;
    transition: background 0.3s ease;
    margin: 10px;
  }

  .btn-hover:hover {
    background-color: #fdd346ff;
  }

  .btn-border-radius.color-9 {
    background-color: #ced4da;
    color: #333;
  }

  .btn-border-radius.color-9:hover {
    background-color: #adadadff;
  }

  .text-center {
    text-align: center;
    margin-bottom: 20px;
  }
   .btn-success{
     background-color: #39f101ff;
   }
   
  .btn-success:hover {
    background-color:  #46c021ff;
  }
.footer{
  display: flex;
  justify-content:center;
  align-items:center
}
  .row {
    display: flex;
    gap: 10px;
    justify-content: center;
    flex-wrap: wrap;
  }
  .header {
    background-color: #000;
    border-top-left-radius: 20px;
    border-top-right-radius: 20px;
    padding: 20px 10px;
    text-align: center;
  }

  .header h3 {
    margin: 0;
    font-size: 1.5rem;
  }
  @media (max-width: 780px) {
    .row {
      flex-direction: column;
      align-items: center;
    }
     .container {
    width: 98%;
    margin: 0 auto;
  }
  .footer{
  display: block;

}
  }
</style>
<div class="container">
  <div class="header">
    <h3><i class="fa-solid fa-headset" style="color: #FFD43B;"></i>
      <strong>Support Form</strong>
    </h3>
  </div>
  <hr>
  <section class="content">
    <div class="row">
      <div class="text-center">
        <!-- Status message displayed here -->
        <?php echo $messageStatus; ?>
      </div>
      <form action="" method="POST" enctype="multipart/form-data">
        <div>
          <h2 class="card-inside-title" for="message">Write Messages:</h2>
          <textarea class="form-control fs-5" id="message" name="message" placeholder="Write your message here..." style="height: 120px;" required></textarea>
        </div>
        <div>
          <h2 class="card-inside-title" for="upload">Choose image..!</h2>
          <input type="file" name="upload" accept="image/*" class="form-control">
        </div>
        <div class="footer">
          <div class="mb-2" style="justify-self: center;"> <button class="btn-hover" type="submit">Submit</button></div>
          <div class="mb-2" style="justify-self: center;"> <a href="user_dashboard.php"> <button style="background-color: red;" class="btn-hover" type="button">Go to dashboar</button></a></div>
          <div class="mb-2" style="justify-self: center;"> <a href="support-ticket.php"><button style="background-color: green;" class="btn-hover" type="button">Your Tickets</button></div>
        </div>
      </form>
    </div>
  </section>
</div>
?>
<?php   include_once("../includes/footer.php");?>
