<?php
include ("../Assets/Connection/Connection.php");
if(isset($_GET['did']))
{
	$del="delete from tbl_faculty where faculty_id='".$_GET['did']."'";
	if($Con->query($del))
	{
?>
<script>
alert("successfully deleted");
window.location="FacultyList.php";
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

  <table width="200" border="1">
    <tr>
      <td>SLNO</td>
      <td>Name</td>
      <td>Email</td>
      <td>Address</td>
      <td>Department</td>
      <td>Contact</td>
      <td>Proof</td>
      <td>Photo</td>
      <td>Action</td>
    </tr>
    <?php
$i="";
$sel="select * from tbl_faculty";
$row=$Con->query($sel);
while($data=$row->fetch_assoc())
{
?>
    <tr>
      <td><?php echo ++$i ?></td>
      <td><?php echo $data['faculty_name'];?></td>
      <td><?php echo $data['faculty_email'];?></td>
       <td><?php echo $data['faculty_address'];?></td>
       <td><?php echo $data['department_id'];?></td>
      <td><?php echo $data['faculty_contact'];?></td>
      <td><img width="300" src="../Assets/Files/FacultyPhotos/FacultyProof/<?php echo $data['faculty_proof'];?>"/></td>    
      <td><img width="300" src="../Assets/Files/FacultyPhotos/FacultyPhoto/<?php echo $data['faculty_photo'];?>"/></td>
      <td><a href="FacultyList.php?did=<?php echo $data['faculty_id'];?>">Delete</a>
     
    </td>
      </tr>
      <?php
}
?>
  </table>
</form>
</body>
</html>