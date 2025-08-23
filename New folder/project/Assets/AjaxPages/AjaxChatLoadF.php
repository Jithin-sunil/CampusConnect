<?php
include("../Connection/Connection.php");
session_start();


$fid = $_SESSION["fid"];
$sid = isset($_GET["sid"]) ? $_GET["sid"] : "";

$selQry = "SELECT * FROM tbl_facultychat 
           WHERE (from_fid = '$fid' AND to_sid = '$sid') 
           OR (from_sid = '$sid' AND to_fid = '$fid') 
           ORDER BY facultychat_datetime";
$result = $Con->query($selQry);
$currentDate = '';

while ($data = $result->fetch_assoc()) {
    $messageDate = date('Y-m-d', strtotime($data["facultychat_datetime"]));
    if ($messageDate != $currentDate) {
        $currentDate = $messageDate;
        echo "<div class='date-divider'>" . date('M d, Y', strtotime($currentDate)) . "</div>";
    }

    $isSent = $data["from_fid"] == $fid;
    $messageClass = $isSent ? "sent" : "received";
?>
    <div class="message <?php echo $messageClass ?>" data-chat-id="<?php echo $data['facultychat_id'] ?>">
        <?php if (!empty($data["chat_file"])) { ?>
            <div class="file-preview">
                <?php if (preg_match('/\.(jpg|jpeg|png|gif)$/i', $data["chat_file"])) { ?>
                    <img src="../Assets/Files/Chat/<?php echo $data["chat_file"] ?>" alt="Attachment">
                <?php } else { ?>
                    <a href="../Assets/Files/Chat/<?php echo $data["chat_file"] ?>" target="_blank">Download File</a>
                <?php } ?>
            </div>
        <?php } ?>
        <div class="message-content"><?php echo $data["facultychat_message"] ?></div>
        <div class="message-time"><?php echo date('h:i A', strtotime($data["facultychat_datetime"])) ?></div>
        <?php if ($isSent) { ?>
            <span class="delete-btn" onclick="deleteMessage(<?php echo $data['facultychat_id'] ?>)">
                <i class="fas fa-trash"></i>
            </span>
        <?php } ?>
    </div>
<?php
}
?>