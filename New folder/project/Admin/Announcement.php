<?php
include ("../Assets/Connection/Connection.php");
if (isset($_POST['btn_submit']))
 {
	 $title=$_POST['txt_title'];
	 $content=$_POST['txt_content'];
	 $poster=$_POST['file_poster'];
	  if($id=="")
	 {
		 $insQry ="insert into tbl_announcement(announcement_title,announcement_content,announcement_poster,announcement_date) value('".$title."','".$content."','".$poster."',curdate())";
		 if ($Con-> query($insQry))
		 { 
			?>
			<script>
			alert("Inserted Successfully")
			window.location="Announcement.php";
			</script>
			<?php
		 }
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
      <td>Title</td>
      <td><label for="txt_title"></label>
      <input type="text" name="txt_title" id="txt_title" /></td>
    </tr>
    <tr>
      <td>Content</td>
      <td><label for="txt_content"></label>
      <input type="text" name="txt_content" id="txt_content" /></td>
    </tr>
     <tr>
      <td>Poster</td>
      <td><label for="file_poster"></label>
      <input type="file" name="file_poster" id="file_poster" /></td>
    </tr>
     <tr>
      <td>Date</td>
      <td><label for="txt_date"></label>
      <input type="date" name="txt_date" id="txt_date" /></td>
    </tr>
	 <tr>
	 <tr>  
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
</form>
</body>
</html>