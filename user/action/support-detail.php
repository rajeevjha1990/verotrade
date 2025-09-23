<?php include_once("../common/application-top.php"); ?>
<?php

$ticketno = base64_decode($_REQUEST['tcode']) ?: '';

// echo $ticketno;

$data = $dbcon->fetchSingle("`support`", " tkt_id = '$ticketno'");
$data_detail = $dbcon->fetch("support_detail", "tkt_id = '$ticketno'");

?>
<?php
if (!empty($_SESSION['user_id'])) {
    $userData = $dbcon->fetchSingle("`user`", "`userid`='$_SESSION[user_id]'");
} else {
    header('location:login.php');
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply'])) {

    $replyMessage = trim($_POST['reply']);
    $constkt = $data['tkt_id'];
  date_default_timezone_set('Asia/Kolkata'); 
$currentDateTime = date("Y-m-d H:i:s");
    $query = "
                `tkt_id`='{$constkt}',
                `reply_by_ref`='{$userData['userid']}',
                `reply_msg`='{$replyMessage}',
                `status`='1',
                `res_date`='$currentDateTime'
                ";
    $done = $dbcon->insertSet("`support_detail`", $query);
    if ($done) {

        header("Location: " . $_SERVER['PHP_SELF'] . '?tcode=' . urlencode($_GET['tcode']));
        exit;
    } else {
        header('Location:' . $_SERVER['HTTP_REFERER']);
    }
}
?>
<?php include_once("../includes/header.php"); ?>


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

        .d-flex {
            justify-content: center;
        }

        .card {
            width: 100%
        }

        .dashboard {
            width: 100%;
        }

    }

    .dashboard {
        margin-top: 10px;
        flex: 1;
        /* padding: 20px; */
        min-height: 120px;
        color: gold;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        font-size: 1.2em;
    }

    .custom-table tbody td {
        border: 1px solid gold;
        padding: 3px;
        color: gold;
    }

    .card {
        width: 90%;
        background-color: #b4acac94;
        border-radius: 10px;
        padding: 10px;
        box-shadow: 0 0 15px rgba(204, 156, 33, 0.7);
    }

    .chat-box {
        background-color: #121212;
        padding: 15px;
        border-radius: 10px;
        max-height: 400px;
        overflow-y: auto;
        font-family: Arial, sans-serif;
        color: gold;
        box-shadow: inset 0 0 10px rgba(255, 215, 0, 0.2);
    }

    .chat-box::-webkit-scrollbar {
        width: 6px;
    }

    .chat-box::-webkit-scrollbar-thumb {
        background-color: gold;
        border-radius: 3px;
    }

    .chat-messages {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .message {
        margin: 10px 0;
        display: flex;
        flex-direction: column;
        padding: 10px;
        border-radius: 8px;
        position: relative;
    }

    .sent {
        border-radius: 20px;
        padding: 15px;
        width: fit-content;
        align-self: flex-end;
        background-color: gold;
        color: black;
        text-align: right;
        border-bottom-right-radius: 0;
    }

    .received {
        border-radius: 20px;
        padding: 15px;
        align-self: flex-start;
        background-color: #f2f3f0ff;
        color: black;
        text-align: left;
        border-bottom-left-radius: 0;
    }

    .message .text {
        margin: 0 0 5px 0;
        font-size: 14px;
        word-wrap: break-word;
    }

    .message .meta {
        font-size: 11px;
        color: black;
    }

    .chat-message input[type="text"] {
        width: 100%;
        padding: 10px;
        border: 1px solid gold;
        background-color: #000;
        color: white;
        border-radius: 5px;
        margin-bottom: 10px;
    }


    .chat-message .btn {
        background-color: gold;
        color: black;
        font-weight: bold;
        border: none;
        padding: 10px 15px;
        border-radius: 5px;
        transition: background-color 0.3s;
    }

    .chat-message .btn:hover {
        background-color: #d4af37;
        color: black;
    }

    .back-btn .btn-warning {
        background-color: gold;
        color: black;
        border: none;
        font-weight: bold;
    }

    .back-btn .btn-warning:hover {
        background-color: #d4af37;
    }

    .top-bar {
        background-color: #000;
        color: #FFD43B;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
        padding: 20px;
        text-align: center;
    }
</style>
<div class="back-btn">
    <a href="support-ticket.php">
        <button class="btn btn-warning">
            <i class="fas fa-reply me-2"></i> Go Back
        </button>
    </a>
</div>

<div class="dashboard">
    <div class="card">
        <div class="chat">
            <div class="chat-header 100 clearfix">
                <div class="top-bar">
                    <h3>
                        <i class="fa-solid fa-headset" style="color: #FFD43B;"></i> <strong>Support Detail For Ticket No: <span class=""><?php echo $ticketno ?> </strong>
                    </h3>
                </div>
                <div class="text-center bg-black pb-2">
                    <?php
                    if ($data['status'] == '0') {
                        echo '<span style="font-size: 18px; color:red;">This ticket has been closed.</span>';
                    } else {
                        echo '<span style="font-size:16px; color:red;">Ticket No : </span><span style="font-size:16px; color:white;">' . $data['tkt_id'] . '</span>';
                    }
                    ?>
                </div>
                <div class="chat-about">
                    <div class="chat-with">

                        <small class=" m-3 " style="color: white;">Ticket No: <span class=""><?php echo $ticketno ?> |
                                <?php echo date("d-m-Y h:i A", strtotime($data['date'])); ?></span></small><br>

                        <!-- <div style="font-size:20px;">Subject : <span style="color:blue ;">
                                    <?php echo ucfirst($data['message']); ?></span>
                            </div><br> -->
                        <div>
                            <p class="p-3"
                                style="background-color:goldenrod;padding:5px;text-align:justify">
                                Content: <?php echo ucfirst($data['message']);  ?></p>
                        </div>
                        <br>

                    </div>
                </div>
            </div>
        </div>
        <?php $count = $dbcon->countRows("support_detail", "tkt_id='{$data['tkt_id']}'");
        if ($count): ?>
            <div class="chat-box">
                <ul class="chat-messages">
                    <?php foreach ($dbcon->fetch("support_detail", "tkt_id='{$data['tkt_id']}'") as $key => $tsd): ?>
                        <?php
                        $isReceived = ($tsd['reply_by_ref'] == $data['user_id']);
                        $messageClass = $isReceived ? 'sent' : 'received';
                        $name = $isReceived ? 'You' : $tsd['reply_by_ref'];
                        ?>
                        <li class="message">
                            <div class=" <?= $messageClass ?>">

                                <span class="meta">
                                    <?php echo $name ?>,
                                    <?php echo  date("d-m-Y h:i A", strtotime($tsd['res_date'])) ?>
                                </span>

                                <p class="text"><?= nl2br($tsd['reply_msg']) ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php else: ?><?php endif; ?>

            <br>
            <div class="chat-message clearfix">
                <form method="POST" id="form" data-value="<?= $data['status'] ?>">
                    <input type="text" name="reply" class="text border-1" placeholder=" Type your reply..."
                        required>
                    <div class="d-flex">
                        <button class="btn btn-hover btn-border-radius color-1">
                            Add Reply
                        </button>
                    </div>
                </form>
            </div>
    </div>
</div>
<?php include_once("../includes/footer.php"); ?>

<script>
    $(document).ready(function() {
        if ($('#form').data('value') == 0) {
            $('#form').hide();
        } else if ($('#form').data('value') == 1) {
            $('#form').show();
        }
    });
</script>