<?php
include("../Assets/Connection/Connection.php");
session_start();

$fid = $_SESSION["fid"]; 

$query = " SELECT 
        CASE 
            WHEN from_fid = '$fid' THEN to_sid
            ELSE from_sid
        END AS student_id,
        MAX(facultychat_datetime) AS last_chat_time
    FROM tbl_facultychat
    WHERE (from_fid = '$fid' OR to_fid = '$fid' OR from_sid = '$fid' OR to_sid = '$fid')
    GROUP BY student_id
    ORDER BY last_chat_time DESC
";
$result = $Con->query($query);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Faculty Chat List</title>
</head>
<body>
    <table border="1" cellpadding="5" >
        <tr>
            <th>Student Name</th>
            <th>Last Message</th>
            <th>Time</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc())
        {   $sid = $row['student_id'];
           

            $studentQry = "SELECT student_name FROM tbl_student WHERE student_id = '$sid'";
            $studentRes = $Con->query($studentQry);
            $student = $studentRes->fetch_assoc();

            $lastMsgQry = " SELECT facultychat_message 
                FROM tbl_facultychat
                WHERE ((from_sid = '$sid' AND to_fid = '$fid') OR (from_fid = '$fid' AND to_sid = '$sid'))
                ORDER BY facultychat_datetime DESC LIMIT 1
            ";
            $lastMsgRes = $Con->query($lastMsgQry);
            $lastMsgRow = $lastMsgRes->fetch_assoc();
            $lastMsg = $lastMsgRow['facultychat_message'];
            ?>
            <tr>
                <td><?php echo $student['student_name']; ?></td>
                <td><?php echo $lastMsg; ?></td>
                <td><?php echo date('Y-m-d h:i A', strtotime($row['last_chat_time'])); ?></td>
                <td><a href="Chat.php?sid=<?php echo $sid; ?>">Open Chat</a></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
