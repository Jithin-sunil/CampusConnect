<?php
include("../Assets/Connection/Connection.php");
session_start();

$sid = $_SESSION["uid"]; 

$query = " SELECT 
        CASE 
            WHEN from_sid = '$sid' THEN to_fid
            ELSE from_fid
        END AS faculty_id,
        MAX(facultychat_datetime) AS last_chat_time
    FROM tbl_facultychat
    WHERE (from_sid = '$sid' OR to_sid = '$sid' OR from_fid = '$sid' OR to_fid = '$sid')
    GROUP BY faculty_id
    ORDER BY last_chat_time DESC
";

$result = $Con->query($query);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title> Chat List</title>
</head>
<body>
    <table border="1" cellpadding="5">
        <tr>
            <th>Faculty Name</th>
            <th>Last Message</th>
            <th>Time</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) {
            $fid = $row['faculty_id'];

            $facultyQry = "SELECT faculty_name FROM tbl_faculty WHERE faculty_id = '$fid'";
            $facultyRes = $Con->query($facultyQry);
            $faculty = $facultyRes->fetch_assoc();

            $lastMsgQry = " SELECT facultychat_message 
                FROM tbl_facultychat
                WHERE 
                    (from_fid = '$fid' AND to_sid = '$sid')
                    OR (from_sid = '$sid' AND to_fid = '$fid')
                ORDER BY facultychat_datetime DESC
                LIMIT 1
            ";
            $lastMsgRes = $Con->query($lastMsgQry);
            $lastMsgRow = $lastMsgRes->fetch_assoc();
            $lastMsg = $lastMsgRow['facultychat_message'] ?? 'No messages yet';

            ?>
            <tr>
                <td><?php echo htmlspecialchars($faculty['faculty_name']); ?></td>
                <td><?php echo htmlspecialchars($lastMsg); ?></td>
                <td><?php echo date('Y-m-d h:i A', strtotime($row['last_chat_time'])); ?></td>
                <td><a href="Chat.php?fid=<?php echo $fid; ?>">Open Chat</a></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
