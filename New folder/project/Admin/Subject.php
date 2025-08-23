<?php
include ("../Assets/Connection/Connection.php");
$subname="";
$subsid="";
$depid="";
$semid="";
if (isset($_POST['btn_submit']))
 {
	   $department=$_POST['sel_department'];
	   $course=$_POST['sel_course'];
	   $semester=$_POST['sel_semester'];
	 $subject=$_POST['txt_subject'];
	
	
	   $insQry ="insert into tbl_subject(course_id,semester_id,subject_name) values('".$course."','".$semester."','".$subject."')";
		 if ($Con-> query($insQry))
		 { 
			?>
			<script>
			alert("Inserted Successfully")
			window.location="Subject.php";
			</script>
			<?php
		 }
	
 }
	 if(isset($_GET['did']))
 {
	 $del="delete from tbl_subject where subject_id='".$_GET['did']."'";
	 if ($Con->query($del))
	 {
 ?>
 <script>
 alert("Deleted")
 window.location="Subject.php";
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
        <select name="sel_course" id="sel_course">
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
      <td>Semester</td>
      <td><label for="sel_semester"></label>
        <select name="sel_semester" id="sel_semester">
          <option>---select semester---</option>
           <?php
		  $sel="select * from tbl_semester";
		  $row=$Con->query($sel);
		  while($data=$row->fetch_assoc())
{
	?>
    <option 
    value="<?php echo $data['semester_id'];?>">
    
	       <?php echo $data['semester_name'];?> </option>
           <?php
}
?>
            
      </select></td>
    </tr>
    <tr>
      <td>Subject</td>
      <td><label for="txt_subject"></label>
     
       <label for="txt_id"></label>
      <input type="text" name="txt_subject"  /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
  <table width="200" border="1">
    <tr>
      <td>SINO</td>
      <td>Department</td>
      <td>Course</td>
       <td>Semester</td>
       <td>Subject</td>
      <td>Action</td>
    </tr>
    <tr>
      <?php
	$i=0;
	$sel="select * from tbl_subject s inner join tbl_course c on s.course_id=c.course_id inner join tbl_department d on c.department_id=d.department_id inner join tbl_semester sem on s.semester_id=sem.semester_id";
	$row=$Con->query($sel);
	while($data=$row->fetch_assoc())
	{
		$i++; 
	?>
    <tr>
      <td><?php echo $i; ?> </td>
      <td><?php echo $data['department_name']; ?> </td>
      <td><?php echo $data['course_name']; ?> </td>
      <td><?php echo $data['semester_name']; ?> </td>
      <td><?php echo $data['subject_name']; ?></td>
      <td><a href="Subject.php?did=<?php echo $data['subject_id'];?>">Delete</a>
      </td>	   
	  </tr>
	  <?php
	}
	?>
    </tr>
  </table><a href="Subject.php">Subject</a>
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
    <html>