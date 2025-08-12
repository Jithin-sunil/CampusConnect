<?php
include ("../Assets/Connection/Connection.php");
if (isset($_POST['btn_register']))
 {
	   $name=$_POST['txt_name'];
	    $email=$_POST['txt_email'];
	   $address=$_POST['txt_address'];
	   $department=$_POST['sel_department'];
	   $course=$_POST['sel_course'];
	   $password=$_POST['txt_password'];
	$repassword=$_POST['txt_repassword'];
	$security=$_POST['sel_question'];
	$answer=$_POST['txt_answer'];
	   $photo=$_FILES['file_photo']['name'];
	$tempphoto=$_FILES['file_photo']['tmp_name'];
	move_uploaded_file($tempphoto,"../Assets/Files/StudentPhotos/StudentPhoto/".$photo);
	$proof=$_FILES['file_proof']['name'];
	$tempproof=$_FILES['file_proof']['tmp_name'];
	move_uploaded_file($tempproof,"../Assets/Files/StudentPhotos/StudentProof/".$proof);
	
	   $insQry="insert into tbl_student(student_name,student_email,student_address,student_photo,student_proof,department_id,course_id,student_password,student_securityquestion,student_answer)values('".$name."','".$email."','".$address."','".$photo."','".$proof."','".$department."','".$course."','".$password."','".$security."','".$answer."')";
if ($Con-> query($insQry))
		 { 
			?>
			<script>
			alert("Registered Successfully")
			window.location="StudentRegistration.php";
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
<form enctype="multipart/form-data" id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
      <input type="text" name="txt_name" id="txt_name" /></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
     <input type="text" name="txt_email" id="txt_email" /></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><label for="txt_address"></label>
      <textarea name="txt_address" id="txt_address" cols="45" rows="5"></textarea></td>
    </tr>
    <tr>
      <td>Photo</td>
      <td><label for="file_photo"></label>
      <input type="file" name="file_photo" id="file_photo" /></td>
    </tr>
    <td>Proof</td>
      <td><label for="file_proof"></label>
      <input type="file" name="file_proof" id="file_proof" /></td>
    </tr>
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
      </select></td>
    </tr>
    <tr>
      <td>Security Question</td>
       <td><label for="sel_question"></label>
        <select name="sel_question" id="sel_question">
          <option>---Security Question---</option>
          <option value="what is your favourite food?">what is your favourite food?</option>
          <option value="who is your role model?">who is your role model?</option>
          <option value="what is your ambition?">what is your ambition?</option>
          <option value="what is your lucky number?">what is your lucky number?</option>
      </select></td>
     <tr>
      <td>Answer</td>
      <td><label for="txt_answer"></label>
      <input type="text" name="txt_answer" id="txt_answer" /></td>
    </tr>
     <tr>
      <td>Password</td>
      <td><label for="txt_password"></label>
      <input type="text" name="txt_password" id="txt_password" /></td>
    </tr>
    <tr>
      <td><p>Re-Password</p></td>
      <td><label for="txt_repassword"></label>
      <input type="text" name="txt_repassword" id="txt_repassword" /></td>
    </tr>
     <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_register" id="btn_register" value="Register" /></td>
    </tr>
    <tr>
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