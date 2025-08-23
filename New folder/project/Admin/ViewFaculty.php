<?php
include ("../Assets/Connection/Connection.php");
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
      <td>SINO</td>
      <td>Name</td>
      <td>Email</td>
      <td>Contact</td>
      <td>Photo</td>
      <td>Department</td>
      <td>Action</td>
    </tr>
    <tr><?php 
	$i=0;
	$sel="select * from tbl_faculty";
	$res=$Con->query($sel);
	while($data=$res->fetch_assoc())
	{
		$i++;
		?>
      <td><?php echo $i;?>;</td>
      <td><?php echo $data['faculty_name']; ?></td>
      <td><?php echo $data['faculty_email']; ?></td>
      <td><?php echo $data['faculty_contact']; ?></td>
      <td><?php echo $data['faculty_photo']; ?></td>
      <td><?php echo $data['department_id']; ?></td>
      <td><a href="AssignSubject.php?fid=<?php echo $data['faculty_id']?>">Assign Subject</a>|
       <a href="Class.php?fid=<?php echo $data['faculty_id'] ?>">Assign Class</a>
    </td>
            </tr>

      <?php
	  }
	  ?>
  </table>
</form>
</body>
</html>