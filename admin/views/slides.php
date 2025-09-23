<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Slides</title>
    <style>
        .new-btn {
            display: inline-block;
            padding: 8px 14px;
            margin-bottom: 15px;
            background: #007bff;
            color: #fff;
            font-weight: bold;
            border-radius: 5px;
            text-decoration: none;
        }
        .new-btn:hover {
            background: #0056b3;
        }
        .action-link {
            margin: 0 5px;
            text-decoration: none;
            font-weight: bold;
        }
        .edit-link { color: green; }
        .remove-link { color: red; cursor: pointer; }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div class="content">
    <h2>Slides</h2>
    <div style="text-align:right;">
        <a href="index.php?action=new_slide" class="new-btn">+ New Slide</a>
    </div>

    <table id="myTable" class="display" style="width:100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Notification</th>
                <th>Link</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($slides as $row){ ?>
                <tr id="row-<?php echo $row['id']; ?>">
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['notification']; ?></td>
                    <td><?php echo $row['link']; ?></td>
                    <td>
                       <a href="index.php?action=edit_slide&id=<?php echo $row['id']; ?>" class="action-link edit-link">Edit</a> |
                        <a href="javascript:void(0)" onclick="confirmDelete(<?php echo $row['id']; ?>)" class="action-link remove-link">Remove</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This slide will be permanently deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'No, cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
              url: "<?php echo SITE_URL; ?>admin/index.php?action=remove_slides",
                type: "POST",
                data: { id: id },
                dataType: "json",
                success: function(response) {
                    if (response.success) {
                        $("#row-" + id).remove();
                        Swal.fire(
                            'Deleted!',
                            'Slide has been removed.',
                            'success'
                        );
                    } else {
                        Swal.fire(
                            'Error!',
                            response.message || 'Something went wrong.',
                            'error'
                        );
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire(
                        'Error!',
                        'AJAX error: ' + error,
                        'error'
                    );
                }
            });
        }
    });
}
</script>
</body>
</html>
