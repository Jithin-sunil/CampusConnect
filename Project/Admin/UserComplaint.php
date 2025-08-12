<?php
include ("../Assets/Connection/Connection.php");
$selqry = "SELECT * FROM tbl_complaint c INNER JOIN tbl_user u ON c.student_id = u.user_id";
$row = $Con->query($selqry);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View Complaints</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
    <table width="80%" border="1">
        <thead>
            <tr>
                <th>SINO</th>
                <th>Subject</th>
                <th>Complaint</th>
                <th>Username</th>
                <th>Contact</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $i = 0;
            if ($row->num_rows > 0) {
                while ($data = $row->fetch_assoc()) {
                    $i++;
            ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $data['complaint_title']; ?></td>
                <td><?php echo $data['complaint_content']; ?></td>
                <td><?php echo $data['user_name']; ?></td>
                <td><?php echo $data['user_contact']; ?></td>
                <td>
                    <?php 
                    if ($data['complaint_status'] == 0) {
                        ?>
                        <a href="ReplyNow.php?replyid=<?php echo $data['complaint_id']?>">ReplyNow</a>
                        <?php
                    } else {
                        echo $data['complaint_reply'];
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