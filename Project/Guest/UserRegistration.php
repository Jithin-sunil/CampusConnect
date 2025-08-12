<?php
include ("../Assets/Connection/Connection.php");
if (isset($_POST['btn_submit']))
{
	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$contact=$_POST['txt_contact'];
	$address=$_POST['txt_address'];
	$gender=$_POST['radio'];
	$dob=$_POST['txt_date'];
	$district=$_POST['sel_district'];
	$place=$_POST['sel_place'];
	$password=$_POST['txt_password'];
	$repassword=$_POST['txt_repassword'];
	$security=$_POST['sel_question'];
	$answer=$_POST['txt_answer'];
	$photo=$_FILES['file_photo']['name'];
	$tempphoto=$_FILES['file_photo']['tmp_name'];
	move_uploaded_file($tempphoto,"../Assets/Files/UserPhotos/".$photo);
	$insQry="insert into tbl_user(user_name,user_email,user_contact,user_address,user_gender,user_dob,user_photo,user_password,place_id,user_securityquestion,user_securityanswer)values('".$name."','".$email."','".$contact."','".$address."','".$gender."','".$dob."','".$photo."','".$password."','".$place."','".$security."','".$answer."')";
if ($Con-> query($insQry))
		 { 
			?>
			<script>
			alert("Inserted Successfully")
			window.location="UserRegistration.php";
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
      <input type="email" name="txt_email" id="txt_email" /></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><label for="txt_contact"></label>
      <input type="text" name="txt_contact" id="txt_contact" /></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><label for="txt_address"></label>
    
        <label for="txt_address"></label>
        <textarea name="txt_address" id="txt_address" cols="45" rows="5"></textarea>
      </tr>
    <tr>
      <td>Gender</td>
      <td><input type="radio" name="radio" id="rad_male" value="male" />
        Male
          <label for="rad_male">
            <input type="radio" name="radio" id="rad_female" value="female" />
          Female</label></td>
    </tr>
    <tr>
      <td>DOB</td>
      <td><label for="txt_date"></label>
        <input type="date" name="txt_date" id="txt_date" /></td>
    </tr>
    <tr>
      <td>District</td>
      <td><label for="sel_district"></label>
        <label for="sel_district"></label>
      <select name="sel_district" id="sel_district" onChange="getplace(this.value)"> 
        <option>---Select District---</option>
        <?php
		$sel="select * from tbl_district";
		$row=$Con->query($sel);
		  while($data=$row->fetch_assoc())
{
		?>
         <option value="<?php echo $data['district_id'];?>">
    
	       <?php echo $data['district_name'];?> </option>
           <?php
}
?>
        
      </select></td>
    </tr>
    <tr>
      <td>Place</td>
      <td><label for="sel_place"></label>
        <select name="sel_place" id="sel_place">
          <option>---Select Place---</option>
      </select></td>
    </tr>
    <tr>
      <td>Photo</td>
      <td><label for="file_photo"></label>
      <input type="file" name="file_photo" id="file_photo" /></td>
    </tr>
     <tr>
      <td>Security Question</td>
       <td><label for="sel_question"></label>
        <select name="sel_question" id="sel_question">
          <option>---Security Question---</option>
          <option value='1'>what is your favourite food?</option>
          <option value='2'>who is your role model?</option>
          <option value='3'>what is your ambition?</option>
          <option value='4'>what is your lucky number?</option>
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
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Sign Up" />
      <input type="submit" name="btn_cancel" id="btn_cancel" value="Cancel" /></td>
    </tr>
  </table>
</form>
</body>
<script src="../Assets/JQ/jQuery.js"></script>
<script>
  function getplace(did) {
    $.ajax({
      url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
      success: function (result) {

        $("#sel_place").html(result);
      }
    });
  }
</script>
</html>