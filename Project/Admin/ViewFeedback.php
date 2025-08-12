<?php
include ("../Assets/Connection/Connection.php");



?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Feedback List</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
    <table width="200" border="1">
        <thead>
            <tr>
                <th>SINO</th>
                <th>Content</th>
                <th>Student </th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $i = 0;
            $sel = "SELECT * FROM tbl_feedback f INNER JOIN tbl_student s ON f.student_id = s.student_id ORDER BY feedback_id DESC";
            $res = $Con->query($sel);
            while ($data = $res->fetch_assoc()) {
                $i++;
            ?>
            <tr>
                <td><?php echo $i;?></td>
                <td><?php echo $data['feedback_content']; ?></td>
                <td><?php echo $data['student_name']; ?> <br>
                    <?php echo $data['student_email']; ?> <br>
              </td>
            </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</form>
</body>
</html>