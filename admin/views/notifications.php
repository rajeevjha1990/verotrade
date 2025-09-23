<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tickets</title>
<style>
.notification-container { width: 80%; margin: auto; padding: 20px; }
.notif-card {
    background: #fff; padding: 15px; margin-bottom: 12px; border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1); transition: 0.2s;
}
.notif-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
.notif-header { display: flex; justify-content: space-between; align-items: center; font-weight: bold; color: #333; }
.notif-msg { margin: 8px 0; color: #555; }
.status-unread { color: orange; font-weight: bold; }

.type-label {
    font-weight: bold;
    color: #333;
    margin-right: 5px;
}

.type-badge {
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: bold;
    color: #fff;
}

.type-sold { background: #28a745; }
.type-buy { background: #007bff; }
.type-deposit { background: #ffc107; color:#333; }
.type-withdraw { background: #dc3545; } /* red */
.type-default { background: #6c757d; }   /* grey */
</style>
</head>
<body>
<div class="content">
  <div class="notification-container">
    <h2>Unread Notifications</h2>
  <?php if(!empty($notifications)) { ?>
    <?php foreach($notifications as $n) { ?>
        <?php if($n['status'] == 0){ ?>
      <div class="notif-card" data-id="<?php echo $n['id']; ?>" onclick="markAsRead(this)">
    <div class="notif-header">
        <span class="notif-user"><?php echo htmlspecialchars($n['user_id']); ?></span>
        <span class="notif-type">
            <span class="type-label">Type:</span>
            <span class="type-badge
                <?php
                    switch($n['type']) {
                        case 'sold': echo 'type-sold'; break;
                        case 'buy': echo 'type-buy'; break;
                        case 'deposit': echo 'type-deposit'; break;
                        case 'withdraw': echo 'type-withdraw'; break;
                        default: echo 'type-default';
                    }
                ?>">
                <?php echo htmlspecialchars($n['type']); ?>
            </span>
        </span>
        </div>
        <div class="notif-msg"><?php echo htmlspecialchars($n['message']); ?></div>
        <div class="notif-status">Status: <span class="status-unread">Unread</span></div>
    </div>
        <?php } ?>
    <?php } ?>
<?php } else { ?>
    <div class="empty">No unread notifications</div>
<?php } ?>
</div>
</div>
</body>
</html>
