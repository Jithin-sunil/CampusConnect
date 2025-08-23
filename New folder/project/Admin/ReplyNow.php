<?php
include ("../Assets/Connection/Connection.php");
if (isset($_POST['btn_submit']))
{
	$reply=$_POST['txt_reply'];
	$upd="update tbl_complaint set complaint_reply='".$reply."',complaint_status='1' where complaint_id='".$_GET['replyid']."'";
if($Con->query($upd))
{
	?>
	<script>
    alert("Update successful")
	window.location="ViewComplaint.php";
    </script>
	<?php
}
}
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
   <?php
$sel="select * from tbl_complaint where complaint_id='".$_GET['replyid']."'";
$row=$Con->query($sel);
$data=$row->fetch_assoc();
?>
 <tr>
      <td>Subject</td>
      <td><?php echo $data['complaint_title'];?></td>
    </tr>
    <tr>
      <td>Complaint</td>
      <td><?php echo $data['complaint_content'];?></td>
    </tr>
    <tr>
      <td>Reply</td>
      <td><label for="txt_reply"></label>
      <textarea name="txt_reply" id="txt_reply" cols="45" rows="5"></textarea></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      <input type="submit" name="btn_cancel" id="btn_cancel" value="Cancel" /></td>
    </tr>
  </table>
</form>
</body>
</html>