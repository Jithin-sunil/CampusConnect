<?php
include("../Connection/Connection.php");
session_start();


$uid =  $_SESSION["uid"];

if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $chatId =  $_GET['facultychat_id'];
    $delQry = "DELETE FROM tbl_facultychat WHERE facultychat_id = '$chatId' AND from_sid = '$uid'";
    echo $Con->query($delQry) ? "Message deleted" : "Deletion failed";
    exit;
}

if (isset($_GET['action']) && $_GET['action'] == 'clear') {
    $fid =  $_GET['fid'];
    $delQry = "DELETE FROM tbl_facultychat 
               WHERE (from_sid = '$uid' AND to_fid = '$fid') 
               OR (from_sid = '$fid' AND to_sid = '$uid')";
    echo $Con->query($delQry) ? "Chat cleared" : "Clear failed";
    exit;
}

if (!isset($_POST['msg']) || !isset($_POST['fid'])) {
    echo "Invalid request";
    exit;
}

$msg =  trim($_POST['msg']);
$fid =  $_POST['fid'];
$filePath = '';

if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $allowedTypes = [
        'image/jpeg', 'image/png', 'image/gif', 'image/jpg',
        'application/pdf', 'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/x-zip-compressed', 'application/zip'
    ];
    $fileType = $_FILES['file']['type'];
    $fileSize = $_FILES['file']['size'];
    $maxFileSize = 5 * 1024 * 1024; 

    if (in_array($fileType, $allowedTypes) && $fileSize <= $maxFileSize) {
        $targetDir = "../Files/Chat/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $fileName = time() . "_" . basename($_FILES["file"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
            $filePath = $fileName;
        } else {
            echo "File upload failed";
            exit;
        }
    } else {
        echo "Invalid file type or size";
        exit;
    }
}

// Check for duplicate message
$checkQry = "SELECT * FROM tbl_facultychat 
             WHERE from_sid = '$uid' 
             AND to_fid = '$fid' 
             AND facultychat_message = '$msg' 
             AND chat_file = '$filePath' 
             AND facultychat_datetime > NOW() - INTERVAL 1 MINUTE";
$checkResult = $Con->query($checkQry);

if ($checkResult->num_rows == 0 && ($msg !== '' || $filePath !== '')) {
    $insQry = "INSERT INTO tbl_facultychat (from_sid, to_fid, facultychat_message, chat_file, facultychat_datetime) 
               VALUES ('$uid', '$fid', '$msg', '$filePath', NOW())";

    if ($Con->query($insQry)) {
        echo "Message sent";
    } else {
        echo "Failed to send message";
    }
} else {
    echo "Duplicate message ignored";
}
?>