<?php
include ("../Assets/Connection/Connection.php");
session_start();
if (isset($_POST['btn_submit']))
{
	$subject=$_POST['txt_subject'];
    $complaint=$_POST['txt_complaint'];
	$insQry="insert into tbl_complaint(complaint_title,complaint_content,student_id)values('".$subject."','".$complaint."','".$_SESSION['uid']."')";
	 if ($Con-> query($insQry))
		 { 
			?>
			<script>
			alert("Inserted Successfully")
			window.location="PostComplaint.php";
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
      <td>Subject</td>
      <td><label for="txt_subject"></label>
      <input type="text" name="txt_subject" id="txt_subject" /></td>
    </tr>
    <tr>
      <td>Complaint</td>
      <td><label for="txt_complaint"></label>
        <label for="txt_complaint"></label>
      <textarea name="txt_complaint" id="txt_complaint" cols="45" rows="5"></textarea></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      <input type="submit" name="btn_cancel" id="btn_cancel" value="Cancel" /></td>
    </tr>
  </table>
  <table width="200" border="1">
    <tr>
      <td>SINO</td>
      <td>Subject</td>
      <td>Complaint</td>
      <td>Action</td>
    </tr>
    <tr>
    <?php
	$selqry="select * from tbl_complaint where student_id='".$_SESSION['uid']."'";
	$row=$Con->query($selqry);
	$data=$row->fetch_assoc();
	$i="";
	?>
    
      <td><?php echo ++$i;?></td>
      <td><?php echo $data['complaint_title'];?></td>
      <td><?php echo $data['complaint_content'];?></td>
      <td><a href="PostComplaint.php?did=<?php echo $data['complaint_id']; ?>">Delete</a></td>
    </tr>
  </table>
</form>
</body>
</html>