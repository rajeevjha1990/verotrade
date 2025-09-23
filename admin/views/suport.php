<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tickets</title>
    <style>
      .unread-row { background-color: #ffecec !important; }  /* unread redish */
      .read-row   { background-color: #eaffea !important; }  /* read greenish */
      .closed-row { background-color: #f2f2f2 !important; color: #888; } /* closed grey */

      tr:hover { background-color: #f0f0f0 !important; }

      .status-open   { color: green; font-weight: bold; }
      .status-unread { color: orange; font-weight: bold; }
      .status-closed { color: red; font-weight: bold; }

      .disabled-link {
        pointer-events: none;
        color: #aaa !important;
        text-decoration: none;
      }
    </style>
</head>
<body>
<div class="content">
  <table id="myTable" class="display" style="width:100%">
      <thead>
        <tr>
          <th>Ticket ID</th>
          <th>User ID</th>
          <th>Message</th>
          <th>Status</th>
          <th>Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($tickets as $t){
          // Row class
          if ($t['status'] == 0) {
              $rowClass = 'unread-row';
              $statusText = '<span class="status-unread">Unread</span>';
          } elseif ($t['status'] == 1) {
              $rowClass = 'read-row';
              $statusText = '<span class="status-open">Open</span>';
          } else {
              $rowClass = 'closed-row';
              $statusText = '<span class="status-closed">Closed</span>';
          }
        ?>
        <tr class="<?php echo $rowClass; ?>">
          <td><?php echo $t['tkt_id']; ?></td>
          <td><?php echo $t['user_id']; ?></td>
          <td><?php echo substr($t['message'],0,50); ?>...</td>
          <td><?php echo $statusText; ?></td>
          <td><?php echo $t['date']; ?></td>
          <td>
            <?php if ($t['status'] == 2) { ?>
              <span class="disabled-link">Closed</span>
            <?php } else { ?>
              <a href="index.php?action=suport_view&tkt_id=<?php echo $t['tkt_id']; ?>">View</a>
            <?php } ?>
          </td>
        </tr>
        <?php } ?>
      </tbody>
  </table>
</div>
</body>
</html>
