<?php
include("../Connection/Connection.php");
session_start();

$Uid = isset($_SESSION['uid']) ? $_SESSION['uid'] : 0;
$GroupId = isset($_GET['gid']) ? $_GET['gid'] : 0;

$sel = "SELECT c.*, s.student_name, s.student_photo 
        FROM tbl_chat c 
        JOIN tbl_student s ON c.student_id = s.student_id 
        WHERE c.chatgroup_id = '$GroupId' 
        ORDER BY c.chat_date, c.chat_time";

$res = $Con->query($sel);
$CurrentDate = '';

while ($row = $res->fetch_assoc()) {
    $MessageDate = date('Y-m-d', strtotime($row["chat_date"]));
    if ($MessageDate != $CurrentDate) {
        $CurrentDate = $MessageDate;
?>
        <div class='date-divider'><?php echo date('M d, Y', strtotime($CurrentDate)); ?></div>
<?php
    }

    $isSent = $row['student_id'] == $Uid;
    $MessageClass = $isSent ? "sent" : "received";
?>
    <div class="message <?php echo $MessageClass; ?>" data-chat-id="<?php echo $row['chat_id']; ?>">
        <div style='display:flex; align-items:center; gap:8px; margin-bottom:4px;'>
            <img src='../Assets/Files/StudentPhotos/StudentPhoto/<?php echo $row['student_photo']; ?>' alt='Photo' style='width:30px; height:30px; border-radius:50%; object-fit:cover;'>
            <strong><?php echo $row['student_name']; ?></strong>
        </div>
        <?php if (!empty($row["chat_file"])) { ?>
            <div class="file-preview">
                <?php if (preg_match('/\.(jpg|jpeg|png|gif)$/i', $row["chat_file"])) { ?>
                    <img src="../Assets/Files/Chat/<?php echo $row['chat_file']; ?>" alt="Attachment">
                <?php } else { ?>
                    <a href="../Assets/Files/Chat/<?php echo $row['chat_file']; ?>" target="_blank">Download File</a>
                <?php } ?>
            </div>
        <?php } ?>
        <div class="message-content"><?php echo $row['chat_message']; ?></div>
        <div class="message-time"><?php echo date('h:i A', strtotime($row['chat_time'])); ?></div>
        <?php if ($isSent) { ?>
            <span class="delete-btn" onclick="deleteMessage(<?php echo $row['chat_id']; ?>)">
                <i class="fas fa-trash"></i>
            </span>
        <?php } ?>
    </div>
<?php
}
?>