<?php
include ("../Assets/Connection/Connection.php");
$district="";
if (isset($_POST['btn_submit']))
{
	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$password=$_POST['txt_password'];
	$insQry="insert into tbl_adminreg(admin_name,admin_email,admin_password) values ('".$name."','".$email."','".$password."')";
	if ($Con->query($insQry))
	{
?>
<script>
alert("Inserted Successfully")
</script>
<?php
	}
	else
	{
		?>
        <script>
		alert("Insertion Unsuccessful")
		</script>
        <?php
	 }}
	 
if(isset($_GET['did']))
{
	$del="delete from tbl_adminreg where admin_id='".$_GET['did']."'";
	if ($Con-> query($del))
	 { 
	 
		?>
		<script>
		alert("Deleted")
		window.location="AdminRegistration.php";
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
      <td>Password</td>
      <td><label for="txt_password"></label>
      <input type="text" name="txt_password" id="txt_password" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
  <table border="1">
  <tr>
  <td>SlNo</td>
  <td>Name</td>
  <td>Email</td>
  <td>Action</td>
  </tr>
  <?php
  $i=0;
  $sel="Select * from tbl_adminreg";
  $row=$Con->query($sel);
  while($data=$row->fetch_assoc())
  {
  
	  $i++;
	  ?>
	  <tr>
	  <td>
	  <?php
	  echo $i;?></td>
      <td>
	  <?php
	  echo $data['admin_name'];
	  ?>
	  </td>
	  <td>
	  <?php
	  echo $data['admin_email'];
	  ?>
	  </td>
      
	  <td>
      <a href="AdminRegistration.php?did=<?php echo $data['admin_id']; ?>">Delete</a>
       <a href="AdminRegistration.php?eid=<?php echo $data['admin_id'];?>">Edit</a></td>	  
      </tr>
	  <?php
  }
  ?>
  
	  
</form>
</body>
</html>