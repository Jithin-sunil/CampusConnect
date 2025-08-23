<?php
include("../Connection/Connection.php");
session_start();

$Uid = isset($_SESSION['uid']) ? $_SESSION['uid'] : 0;

if (isset($_GET['action'])) {
    $Action = $_GET['action'];

    if ($Action == "delete" && isset($_GET['chat_id'])) {
        $ChatId = $_GET['chat_id'];
        $del = "DELETE FROM tbl_chat WHERE chat_id = '$ChatId' AND student_id = '$Uid'";
        echo $Con->query($del) ? "Deleted" : "Failed to delete";
        exit;
    }

    if ($Action == "clear" && isset($_GET['gid'])) {
        $GroupId = $_GET['gid'];
        $delAll = "DELETE FROM tbl_chat WHERE chatgroup_id = '$GroupId' AND student_id = '$Uid'";
        echo $Con->query($delAll) ? "Cleared" : "Failed to clear";
        exit;
    }
}

$Message = isset($_POST['message']) ? trim($_POST['message']) : '';
$GroupId = isset($_POST['gid']) ? $_POST['gid'] : 0;
$FilePath = '';

if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $allowedTypes = [
        'image/jpeg', 'image/png', 'image/gif', 'image/jpg',
        'application/pdf', 'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/x-zip-compressed', 'application/zip'
    ];
    $FileType = $_FILES['file']['type'];
    $FileSize = $_FILES['file']['size'];
    $MaxFileSize = 5 * 1024 * 1024; // 5MB

    if (in_array($FileType, $allowedTypes) && $FileSize <= $MaxFileSize) {
        $TargetDir = "../Assets/Files/Chat/";
        if (!is_dir($TargetDir)) {
            mkdir($TargetDir, 0755, true);
        }

        $FileName = time() . "_" . basename($_FILES["file"]["name"]);
        $TargetFile = $TargetDir . $FileName;

        if (move_uploaded_file($_FILES["file"]["tmp_name"], $TargetFile)) {
            $FilePath = $FileName;
        } else {
            echo "File upload failed";
            exit;
        }
    } else {
        echo "Invalid file type or size";
        exit;
    }
}

if ($Message !== '' || $FilePath !== '') {
    $Date = date('Y-m-d');
    $Time = date('H:i:s');

    $ins = "INSERT INTO tbl_chat (chat_message, chat_date, chat_time, student_id, chatgroup_id, chat_file) 
            VALUES ('$Message', '$Date', '$Time', '$Uid', '$GroupId', '$FilePath')";

    echo $Con->query($ins) ? "Message sent" : "Failed to send message";
} else {
    echo "Empty message or file";
}
?>