<?php
include ("../Assets/Connection/Connection.php");
if (isset($_POST['btn_submit']))
{
	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$address=$_POST['txt_address'];		
	$department=$_POST['sel_department'];
	$contact=$_POST['txt_contact'];
	$password=$_POST['txt_password'];
	$repassword=$_POST['txt_repassword'];
	
	
	$proof=$_FILES['file_proof']['name'];
	$tempproof=$_FILES['file_proof']['tmp_name'];
	move_uploaded_file($tempproof,"../Assets/Files/FacultyPhotos/FacultyProof/".$proof);
	
	$photo=$_FILES['file_photo']['name'];
	$tempphoto=$_FILES['file_photo']['tmp_name'];
	move_uploaded_file($tempphoto,"../Assets/Files/FacultyPhotos/FacultyPhoto/".$photo);
	
	$insQry="insert into tbl_faculty(faculty_name,faculty_email,faculty_address,faculty_contact,faculty_proof,faculty_photo,faculty_password,faculty_repassword,department_id)values('".$name."','".$email."','".$address."','".$contact."','".$proof."','".$photo."','".$password."','".$repassword."','".$department."')";
if ($Con-> query($insQry))
		 { 
			?>
			<script>
			alert("Inserted Successfully")
			window.location="FacultyRegistration.php";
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
<form enctype="multipart/form-data" action="" method="post"  name="form1" id="form1">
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
      <td>Department</td>
      <td><label for="sel_department"></label>
        <label for="sel_department"></label>
      <select name="sel_department" id="sel_department" onChange="getsubject(this.value)"> 
        <option>---Select Department---</option>
       <?php
		$sel="select * from tbl_department";
		$row=$Con->query($sel);
		  while($data=$row->fetch_assoc())
{
		?>
         <option value="<?php echo $data['department_id'];?>">
    
	       <?php echo $data['department_name'];?> </option>
           <?php
}
?>

</select>
    </tr>
    <tr>
      <td>Contact</td>
      <td><label for="txt_contact"></label>
      <input type="text" name="txt_contact" id="txt_contact" /></td>
    </tr>
    <tr>
      <td>Proof</td>
     <td><label for="file_proof"></label>
      <input type="file" name="file_proof" id="file_proof" /></td>
    </tr>
    </tr>
    <tr>
      <td>Photo</td>
      <td><label for="file_photo"></label>
      <input type="file" name="file_photo" id="file_photo" /></td>
    </tr>
     <tr>
      <td>Password</td>
      <td><label for="txt_password"></label>
      <input type="text" name="txt_password" id="txt_password" /></td>
    </tr>
    <tr>
      <td>Re-Password</td>
      <td><label for="txt_repassword"></label>
      <input type="text" name="txt_repassword" id="txt_repassword" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Sign Up" />
      <input type="submit" name="btn_cancel" id="btn_cancel" value="Cancel" /></td>
    </tr>
  </table>
</form>
</body>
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
    <html>
