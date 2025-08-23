<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>SINO</td>
      <td>Title</td>
      <td>Content</td>
      <td>Reply</td>
      <td>User</td>
      <td>Action</td>
    </tr>
   <?php
	include("../Assets/Connection/connection.php");
	$selq="select * from tbl_complaint c inner join tbl_student s on c.student_id=s.student_id ";
	$row=$Con->query($selq);
	while($data=$row->fetch_assoc())
	{
	?>
    <tr>
      <td><?php echo $data['complaint_id'];?></td>
      <td><?php echo $data['complaint_title']; ?></td>
      <td><?php echo $data['complaint_content'];?></td>
      <td><?php echo $data['complaint_reply'];?></td>
      <td><?php echo $data['student_id'];?></td>
      <td><?php echo $data['complaint_status'];?></td>
      <td><a href="ReplyNow.php?replyid=<?php echo $data['complaint_id'];?>">Reply Now</a></td>
    </tr>
    <?php
	}
	?>
  </table>
</form>
</body>
</html>