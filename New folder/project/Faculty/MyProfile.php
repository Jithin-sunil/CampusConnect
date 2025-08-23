<?php
include("../Assets/Connection/Connection.php");
session_start();
$selqry="select * from tbl_faculty f inner join tbl_department d on f.department_id=d.department_id  where faculty_id='".$_SESSION['fid']."'";
$res=$Con->query($selqry);
$data=$res->fetch_assoc();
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
      <td colspan="2"><img width="200" src="../Assets/Files/FacultyPhotos/<?php echo $data['faculty_photo'];?>" /></td></td>
    </tr>
      <td>Name</td>
      <td><?php echo $data['faculty_name']; ?></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><?php echo $data['faculty_email'];?></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><?php  echo $data['faculty_address'];?></td>
    </tr>
    <tr>
      <td>Department</td>
      <td><?php  echo $data['department_name'];?></td>
    </tr>
    <tr>
      <td>Subject</td>
      <td><?php  echo $data['subject_name'];?></td>
    </tr>
        <tr>
      <td>Contact</td>
      <td></td>
    </tr>
    <tr>
    <tr>
      <td colspan="3"><a href="EditProfile.php">EditProfile</a>
        <a href="ChangePassword">ChangePassword</a>
      </td></td>
</tr>
  </table>
</form>
</body>
</html>