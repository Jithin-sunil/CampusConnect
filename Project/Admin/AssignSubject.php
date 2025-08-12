<?php
include ("../Assets/Connection/Connection.php");
if (isset($_POST['btn_submit']))
 {
	   
	   $department=$_POST['sel_department'];
	   $course=$_POST['sel_course'];
	 $subject=$_POST['sel_subject'];
	  $insQry ="insert into tbl_assignsubject(faculty_id,department_id,course_id,subject_id) values('".$_GET['fid']."','".$department."','".$course."','".$subject."')";
		 if ($Con-> query($insQry))
		 { 
			?>
			<script>
			alert("Inserted Successfully")
			window.location="AssignSubject.php";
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
      <td>Department</td>
      <td><label for="sel_department"></label>
        <select name="sel_department" id="sel_department" onChange="getcourse(this.value)">
          <option>---select department---</option>
           <?php
		  $sel="select * from tbl_department";
		  $row=$Con->query($sel);
		  while($data=$row->fetch_assoc())
{
	?>
    <option 
    value="<?php echo $data['department_id'];?>">
    
	       <?php echo $data['department_name'];?> </option>
           <?php
}
?>
      </select></td>
    </tr>
    <tr>
      <td>Course</td>
      <td><label for="sel_course"></label>
        <select name="sel_course" id="sel_course" onChange="getsubject(this.value)">
          <option>---select course---</option>
          <?php
		  $sel="select * from tbl_course";
		  $row=$Con->query($sel);
		  while($data=$row->fetch_assoc())
{
	?>
    <option 
    value="<?php echo $data['course_id'];?>">
    
	       <?php echo $data['course_name'];?> </option>
           <?php
}
?>
      </select></td>
    </tr>
    <tr>
      <td>Subject</td>
      <td><label for="sel_subject"></label>
        <select name="sel_subject" id="sel_subject" >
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
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
</form>
</body>
<script src="../Assets/JQ/jQuery.js"></script>
<script>
  function getcourse(did) {
    $.ajax({
      url: "../Assets/AjaxPages/AjaxCourse.php?did=" + did,
      success: function (result) {

        $("#sel_course").html(result);
      }
    });
  }
  </script>
  <script src="../Assets/JQ/jQuery.js"></script>
<script>
  function getsubject(did) {
    $.ajax({
      url: "../Assets/AjaxPages/AjaxSubject.php?did=" + did,
      success: function (result) {

        $("#sel_subject").html(result);
      }
    });
  }
  </script>
</html>