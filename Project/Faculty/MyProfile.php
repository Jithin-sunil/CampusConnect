<?php
include("../Assets/Connection/Connection.php");
session_start();



$selqry = "SELECT * FROM tbl_faculty f INNER JOIN tbl_department d ON f.department_id = d.department_id WHERE f.faculty_id='" . $_SESSION['fid'] . "'";
$res = $Con->query($selqry);

if ($res->num_rows > 0) {
    $data = $res->fetch_assoc();
} 
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Faculty Profile</title>
</head>
<body>
<h2 align="center">My Profile</h2>
<form enctype="multipart/form-data" id="form1" name="form1" method="post" action="">
    <table width="400" border="1" align="center">
        <tr>
            <td colspan="2" align="center">
                <img width="200" src="../Assets/Files/FacultyPhotos/FacultyPhoto/<?php echo $data['faculty_photo'];?>" alt="Faculty Photo"/>
            </td>
        </tr>
        <tr>
            <td>Name</td>
            <td><?php echo $data['faculty_name']; ?></td>
        </tr>
        <tr>
            <td>Email</td>
            <td><?php echo $data['faculty_email'];?></td>
        </tr>
        <tr>
            <td>Address</td>
            <td><?php echo $data['faculty_address'];?></td>
        </tr>
        <tr>
            <td>Department</td>
            <td><?php echo $data['department_name'];?></td>
        </tr>
        <tr>
            <td>Contact</td>
            <td><?php echo $data['faculty_contact'];?></td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <a href="EditProfile.php">Edit Profile</a> |
                <a href="ChangePassword.php">Change Password</a>
            </td>
        </tr>
    </table>
</form>
</body>
</html>
