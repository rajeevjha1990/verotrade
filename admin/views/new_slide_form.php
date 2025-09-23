<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>New Slide</title>
</head>
<body>
  <div class="container mt-5">
    <div class="content">
      <h2>New Slide</h2>
    <?php
    if(isset($slide)){
      $id = $slide['id'];
      $notification = $slide['notification'];
      $link = $slide['link'];
      } else {
          $id = "";
          $notification = "";
          $link = "";
      }

      $error = $_SESSION['error'] ?? '';
      $success = $_SESSION['success'] ?? '';
      unset($_SESSION['error'], $_SESSION['success']);
      ?>
      <?php if (!empty($error)) { ?>
        <div class="alert alert-danger mb-3">
          <?php echo $error; ?>
        </div>
      <?php } ?>

      <?php if (!empty($success)) { ?>
        <div class="alert alert-success">
          <?php echo $success; ?>
        </div>
      <?php } ?>

      <form method="post" action="index.php?action=add_slide">
        <input value="<?php echo $id; ?>" type="hidden" name="id" id="id" class="form-control"/>
        <div class="row g-3">
          <div class="col-md-6">
            <label for="notification" class="form-label">Notification</label>
            <input value="<?php echo $notification; ?>" type="text" name="notification" id="notification" class="form-control"/>
          </div>
          <div class="col-md-6">
            <label for="link" class="form-label">Link</label>
            <input value="<?php echo $link; ?>" type="text" name="link" id="link" class="form-control" />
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
