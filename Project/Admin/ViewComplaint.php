<?php
include("../Assets/Connection/connection.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View Complaints</title>

</head>

<body>
<form id="form1" name="form1" method="post" action="">
    <h3>Complaints</h3>
    <table width="100%" border="1">
        <thead>
            <tr>
                <th>SINO</th>
                <th>Title</th>
                <th>Content</th>
                <th>Reply</th>
                <th>Student</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 0;
            $selq = "SELECT * FROM tbl_complaint c INNER JOIN tbl_student s ON c.student_id = s.student_id ORDER BY complaint_id DESC";
            $row = $Con->query($selq);
            if ($row->num_rows > 0) {
                while ($data = $row->fetch_assoc()) {
                    $i++;
            ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $data['complaint_title']; ?></td>
                <td><?php echo $data['complaint_content']; ?></td>
                <td><?php echo $data['complaint_reply'] ? $data['complaint_reply'] : 'N/A'; ?></td>
                <td><?php echo $data['student_name']; ?></td>
                <td>
                    <?php
                    if ($data['complaint_status'] == 0) {
                    ?>
                        <a href="ReplyNow.php?replyid=<?php echo $data['complaint_id'];?>">Reply Now</a>
                    <?php
                    } else {
                        echo 'Reply Sent';
                    }
                    ?>
                </td>
            </tr>
            <?php
                }
            } else {
            ?>
            <tr>
                <td colspan="6">No complaints found.</td>
            </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</form>
</body>
</html>