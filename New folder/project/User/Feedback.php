<?php
session_start();
include("../Assets/Connection/connection.php");
if(isset($_POST['btn_submit']))
{
	$content=$_POST['txt_content'];
	$ins="insert into tbl_feedback (feedback_content,student_id) values ('".$content."','".$_SESSION['uid']."')";
	if($Con->query($ins))
	{
		?>
        <script>
        alert("Successful")
        </script>
        <?php
	}
}
if(isset($_GET['did']))
{
	$del="delete from tbl_feedback where feedback_id='".$_GET['did']."'";
	if($Con->query($del))
	{
		?>
        <script>
        alert("Deletion Successfull")
		window.location="Feedback.php";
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
    <tr>
      <th scope="row">Content</th>
      <td><label for="txt_content"></label>
      <textarea name="txt_content" id="txt_content" cols="45" rows="5"></textarea></td>
    </tr>
    <tr>
      <th colspan="2" scope="row"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></th>
    </tr>
  </table>
  <table width="200" border="1">
    <tr>
      <th scope="col">Sl No</th>
      <th scope="col">Content</th>
      <th scope="col">Action</th>
    </tr>
    <?php
	$sel="select * from tbl_feedback where student_id='".$_SESSION['uid']."'";
	$row=$Con->query($sel);
	$i="";
	while($data=$row->fetch_assoc())
	{
	?>
    <tr>
      <td><?php echo ++$i;?></td>
      <td><?php echo $data['feedback_content'];?></td>
      <td><a href="Feedback.php?did=<?php echo $data['student_id'];?>">Delete</a></td>
    </tr>
    <?php
	}
	?>
  </table>
  <p></p>
</form>
</body>
</html>