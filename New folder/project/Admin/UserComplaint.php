<?php
include ("../Assets/Connection/Connection.php");
$selqry="select * from tbl_complaint c inner join tbl_user u on c.student_id=u.user_id";
	$row=$Con->query($selqry);
?>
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
      <td>Subject</td>
      <td>Complaint</td>
      <td>UserName</td>
      <td>Contact</td>
      <td>Action</td>
    </tr>
    <tr>
    <?php 
	while($data=$row->fetch_assoc())
	{
		?>
      <td><?php echo $data['complaint_id'];?></td>
      <td><?php echo $data['complaint_title'];?></td>
      <td><?php echo $data['complaint_content'];?></td>
      <td><?php echo $data['user_name'];?></td>
      <td><?php echo $data['user_contact'];?></td>
      <td><a href="ReplyNow.php?replyid=<?php echo $data['complaint_id']?>">ReplyNow</a></td>
    </tr>
    <?php
	}
	?>
  </table>
</form>
</body>
</html>