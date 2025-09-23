<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Support Ticket</title>
</head>
<body>
<div class="content">
    <h3>Ticket #<?php echo $ticket['tkt_id']; ?></h3>
    <p><b>User:</b> <?php echo $ticket['user_id']; ?></p>
    <p><b>Message:</b> <?php echo $ticket['message']; ?></p>
    <hr>
    <h4>Conversation</h4>
<?php if (!empty($conversations)) { ?>
    <div style="border:1px solid #ccc; padding:10px; max-height:300px; overflow-y:auto;">
        <?php foreach($conversations as $c){
            $isAdmin = ($c['reply_by_ref'] == 'admin');
        ?>
            <div style="
                margin-bottom:10px;
                padding:8px 12px;
                border-radius:8px;
                max-width:70%;
                clear:both;
                background:<?php echo $isAdmin ? '#e9f7ef' : '#f8f9fa'; ?>;
                float:<?php echo $isAdmin ? 'right' : 'left'; ?>;
                text-align:<?php echo $isAdmin ? 'right' : 'left'; ?>;
            ">
                <b><?php echo ucfirst($c['reply_by_ref']); ?>:</b><br>
                <?php echo nl2br(htmlspecialchars($c['reply_msg'])); ?><br>
                <small><?php echo $c['res_date']; ?></small>
            </div>
            <div style="clear:both;"></div>
        <?php } ?>
    </div>
<?php }  ?>


    <form method="post" action="index.php?action=reply_ticket" enctype="multipart/form-data" style="margin-top:15px;">
        <input type="hidden" name="tkt_id" value="<?php echo $ticket['tkt_id']; ?>">
        <input type="hidden" name="user_id" value="<?php echo $ticket['user_id']; ?>">
        <textarea name="reply_msg" rows="3" style="width:100%; border:1px solid #ccc; border-radius:5px;" required></textarea><br>
          <input type="file" name="media"><br><br>
        <div style="text-align:right; margin-top:5px;">
          <button type="submit" name="action" value="reply"
              style="background:#007bff; color:#fff; border:none; padding:8px 14px; border-radius:5px; cursor:pointer;">
              Send Reply
          </button>
          <?php if ($loggedAdmin) { ?>
              <button type="submit" name="action" value="close"
                  style="background:#dc3545; color:#fff; border:none; padding:8px 14px; border-radius:5px; cursor:pointer;">
                  Close Ticket
              </button>
          <?php } ?>
      </div>
    </form>
</div>
</body>
</html>
