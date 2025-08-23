<?php
include ("../Assets/Connection/Connection.php");
session_start();
$sel="select * from tbl_faculty where faculty_id=".$_SESSION['fid'];
$row=$Con->query($sel);
$data=$row->fetch_assoc();
$deptId=$data["department_id"];
if (isset($_POST['btn_submit']))
 {
	   $lastdate=$_POST['txt_lastdate'];
	  
	   $subject=$_POST['sel_subject'];
	    $file=$_FILES['file_file']['name'];
	$tempfile=$_FILES['file_file']['tmp_name'];
	move_uploaded_file($tempfile,"../Assets/Files/FacultyPhotos/AssignmentFile/".$file);
	    
		 $insQry="insert into tbl_assignment(assignment_lastdate,assignment_file,subject_id,faculty_id,assignment_date)values('".$lastdate."','".$file."','".$subject."','".$_SESSION['fid']."',curdate())";
if ($Con-> query($insQry))
		 { 
			?>
			<script>
			alert("Inserted Successfully")
			window.location="AddAssignment.php";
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
<form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
  <table width="200" border="1">
    <tr>
      <td>Last Date</td>
      <td><label for="txt_lastdate"></label>
      <input type="date" name="txt_lastdate" id="txt_lastdate" /></td>
    </tr>
    <tr>
      <td>File</td>
      <td><label for="file_file"></label>
      <input type="file" name="file_file" id="file_file" /></td>
    </tr>
    
    </tr>
     <tr>
      <td>Course</td>
     <td><label for="sel_course"></label>
        <select name="sel_course" id="sel_course" onChange="getsubject()">
          <option>---select course---</option>
          <?php
		  $sel="select * from tbl_course where department_id='".$deptId."'";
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
     <td><label for="sel_course"></label>
        <select name="sel_semester" id="sel_semester" onChange="getsubject()">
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
    </tr>
<tr>
      <td>Subject</td>
      <td><label for="sel_subject"></label>
        <select name="sel_subject" id="sel_subject">
          <option>---select subject---</option>
          
            
      </select>  </td>
       </tr>
       
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
</form>
</body>
</html>
<script src="../Assets/JQ/jQuery.js"></script>

 <script>
  function getsubject() {
	  
	  var cid = document.getElementById("sel_course").value;
	  var sid=document.getElementById("sel_semester").value
    $.ajax({
      url: "../Assets/AjaxPages/AjaxAssignSubject.php?cid=" + cid+"&sid="+sid,
      success: function (result) {

        $("#sel_subject").html(result);
      }
    });
  }
</script>