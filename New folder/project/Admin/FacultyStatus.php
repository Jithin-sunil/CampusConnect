
<?php
include("../Assets/Connection/connection.php");
if(isset($_GET['did']))
{
	
	$upd="update tbl_faculty set faculty_status='2' where faculty_id='".$_GET['did']."'";
	if($Con->query($upd))
	{
		?>
        <script>
		alert("Rejecton successfull")
		window.location="FacultyStatus.php";
		</script>
        <?php
	}
	else
	{
		?>
        <script>
		alert("ERROR!")
		window.location="FacultyStatus.php";
		</script>
        <?php
		
	}	
}
if(isset($_GET['rid']))
{
	$upd="update tbl_faculty set faculty_status='1' where faculty_id='".$_GET['fid']."'";
	if($Con->query($upd))
	{
		?>
        <script>
		alert("Approval successfull")
		window.location="FaultyStatus.php";
		</script>
        <?php
	}
	else
	{
		?>
        <script>
		alert("ERROR!")
		window.location="FacultyStatus.php";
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
  <table width="578" border="1">
    <tr>
      <td width="90">Faculty_ID</td>
      <td width="90">Name</td>
      <td width="90">Address</td>
      <td width="90">Department</td>
      <td width="90">Subject</td>
      <td width="90">Contact</td>
      <td width="90">Proof</td>
      <td width="90">Photo</td>
      <td width="90">Password</td>
      <td width="90">Re-Password</td>
      <td width="90">Action</td>
    </tr>
    <?php
	$sel="select * from tbl_faculty ";
	$row=$Con->query($sel);
	while($data=$row->fetch_assoc())
	{
	?>
    <tr>
      <td><?php echo $data['faculty_id'];?></td>
      <td><?php echo $data['faculty_name'];?></td>
      <td><?php echo $data['faculty_address'];?></td>
      <td><?php echo $data['department_id'];?></td>
      <td><?php echo $data['subject_id'];?></td>
      <td><?php echo $data['faculty_contact'];?></td> 
       <td><img width="300" src="../Assets/Files/FacultyPhotos/FacultyProof/<?php echo $data['faculty_proof'];?>" /></td>
       <td><img width="300" src="../Assets/Files/FacultytPhotos/FacultytPhoto/<?php echo $data['faculty_photo'];?>" /></td>
       <td><?php echo $data['faculty_password'];?></td>
       <td><?php echo $data['faculty_repassword'];?></td>
<td>
<?php
if($data['faculty_status']==0)
{
	?>
<a href="FacultyStatus.php?aid=<?php echo  $data['faculty_id']; ?>">Accept</a>|<a href="FacultyStatus.php?did=<?php echo $data['faculty_id']; ?>">Reject</a>
<?php
}
else if($data['faculty_status']==2)
{
	?>
    <a href="FacultyStatus.php?aid=<?php echo  $data['faculty_id']; ?>">Accept</a>
    <?php
}
else
{
	?>
	<a href="FacultyStatus.php?did=<?php echo $data['faculty_id']; ?>">Reject</a>
    <?php
}
?>
</td>
    </tr>
    <?php
	}
	?>
  </table>
</form>

</body>
</html>