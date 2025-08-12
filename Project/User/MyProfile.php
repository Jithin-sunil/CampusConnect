<?php
include("../Assets/Connection/Connection.php");
session_start();



$seluser = "SELECT * FROM tbl_user u INNER JOIN tbl_place p ON u.place_id = p.place_id INNER JOIN tbl_district d ON p.district_id = d.district_id WHERE user_id = '" . $_SESSION['uid'] . "'";
$res = $Con->query($seluser);

if ($res->num_rows > 0) {
    $data = $res->fetch_assoc();
} 
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>My Profile</title>
</head>

<body>
<h2 align="center">My Profile</h2>
<form id="form1" name="form1" method="post" action="">
    <table width="400" border="1" align="center">
        <tr>
            <td colspan="2" align="center">
                <img width="200" src="../Assets/Files/UserPhotos/<?php echo $data['user_photo'];?>" alt="User Photo" />
            </td>
        </tr>
        <tr>
            <td width="203">Name</td>
            <td width="197"><?php echo $data['user_name']; ?></td>
        </tr>
        <tr>
            <td>Email</td>
            <td><?php echo $data['user_email'];?></td>
        </tr>
        <tr>
            <td>Contact</td>
            <td><?php echo $data['user_contact'];?></td>
        </tr>
        <tr>
            <td>Address</td>
            <td><?php echo $data['user_address'];?></td>
        </tr>
        <tr>
            <td>District</td>
            <td><?php echo $data['district_name'];?></td>
        </tr>
        <tr>
            <td>Place</td>
            <td><?php echo $data['place_name'];?></td>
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
