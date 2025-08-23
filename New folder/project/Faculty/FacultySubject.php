<?php
include ("../Assets/Connection/Connection.php");
session_start();
if (isset($_POST['btn_submit']))
 {
	 $subject=$_POST['sel_subject'];
	 $insQry="insert into tbl_facultysubject(subject_id)values('".$subject."')";
if ($Con-> query($insQry))
		 { 
			?>
			<script>
			alert("Inserted Successfully")
			window.location="FacultySubject.php";
			</script>
			<?php
		 }
}
if(isset($_GET['did']))
 {
	 $del="delete from tbl_facultysubject where subject_id='".$_GET['did']."'";
	 if ($Con->query($del))
	 {
 ?>
 <script>
 alert("Deleted")
 window.location="FacultySubject.php";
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
     <td><label for="sel_subject"></label>
        <select name="sel_subject" id="sel_subject">
          <option>---select subject---</option>
          <?php
		  $sel="select * from tbl_subject";
		  $row=$Con->query($sel);
		  while($data=$row->fetch_assoc())
{
	?>
    <option 
    value="<?php echo $data['subject_id'];?>">
    
	       <?php echo $data['subject_name'];?> </option>
           <?php
}
?>
</select></td>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
  <table width="200" border="1">
    <tr>
      <td>SINO</td>
      <td>Subject</td>
      <td>Action</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
  </table>
</form>
</body>
</html>