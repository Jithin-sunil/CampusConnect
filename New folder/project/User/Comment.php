<?php
include("../Assets/Connection/Connection.php");
session_start();

$postid = $_GET['pid'];

$sel = "select * from tbl_post where post_id = '$postid'";
$res = $Con->query($sel);
$post = $res->fetch_assoc();


if (isset($_POST['btn_submit'])) {
    $details = $_POST['txt_details'];
    $studentId = $_SESSION['uid'];  
    
    $ins = "insert into tbl_comment (post_id,comment_details,)
            values('".$post."','".$details."')";
    
    if ($Con->query($ins)) 
		 { 
			?>
			<script>
			alert("Inserted Successfully")
			window.location="Comment.php";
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
<h2 align="center">Comment</h2>
<p>&nbsp;</p>
<p>&nbsp;</p>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Details</td>
      <td><label for="txt_details"></label>
      <textarea name="txt_details" id="txt_details" cols="45" rows="5"></textarea></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
</form>
<p>&nbsp;</p>
</body>
</html>
