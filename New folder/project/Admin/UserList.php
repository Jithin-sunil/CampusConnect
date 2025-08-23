<?php
include ("../Assets/Connection/Connection.php");
if(isset($_GET['did']))
{
	$del="delete from tbl_user where user_id='".$_GET['did']."'";
	if($Con->query($del))
	{
?>
<script>
alert("successfully deleted")
window.location="UserList.php";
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
      <td>SLNO</td>
      <td>Name</td>
      <td>Email</td>
      <td>Contact</td>
      <td>Gender</td>
      <td>Address</td>
      <td>Photo</td>
      <td>Action</td>
    </tr>
<?php
$i="";
$sel="select * from tbl_user";
$row=$Con->query($sel);
while($data=$row->fetch_assoc())
{
?>
    <tr>
      <td><?php echo ++$i ?></td>
      <td><?php echo $data['user_name'];?></td>
      <td><?php echo $data['user_email'];?></td>
      <td><?php echo $data['user_contact'];?></td>
      <td><?php echo $data['user_gender'];?></td>
      <td><?php echo $data['user_address'];?></td>
      <td><img width="300" src="../Assets/Files/UserPhotos/<?php echo $data['user_photo'];?>"/></td>
      <td><a href="UserList.php"? did=<?php echo $data['user_id'];?>">Delete</a></td>
      <?php
}
?>
    </tr>
  </table>
</form>
</body>
</html>