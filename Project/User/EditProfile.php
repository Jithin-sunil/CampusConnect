<?php
session_start();
include("../Assets/Connection/connection.php");



$name = "";
$email = "";
$contact = "";
$address = "";

$selqry = "SELECT * FROM tbl_user WHERE user_id='" . $_SESSION['uid'] . "'";
$res = $Con->query($selqry);
if ($res->num_rows > 0) {
    $data = $res->fetch_assoc();
    $name = $data['user_name'];
    $email = $data['user_email'];
    $contact = $data['user_contact'];
    $address = $data['user_address'];
}

if (isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $email = $_POST['txt_email'];
    $contact = $_POST['txt_contact'];
    $address = $_POST['txt_address'];
    
    $upd = "UPDATE tbl_user SET user_name='".$name."', user_email='".$email."', user_contact='".$contact."', user_address='".$address."' WHERE user_id='".$_SESSION['uid']."'";
    
    if ($Con->query($upd)) {
        ?>
        <script>
            alert("Update Successfull");
            window.location="MyProfile.php";
        </script>
        <?php
    } else {
        ?>
        <script>
            alert("Update Failed");
            window.location="MyProfile.php";
        </script>
        <?php
    }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Edit User Profile</title>
</head>

<body>
<h2 align="center">Edit Profile</h2>
<form id="form1" name="form1" method="post" action="">
    <table width="400" border="1" align="center">
        <tr>
            <td>Name</td>
            <td>
                <input type="text" name="txt_name" id="txt_name" value="<?php echo $name; ?>" required />
            </td>
        </tr>
        <tr>
            <td>Email</td>
            <td>
                <input type="text" name="txt_email" id="txt_email" value="<?php echo $email; ?>" required />
            </td>
        </tr>
        <tr>
            <td>Contact</td>
            <td>
                <input type="text" name="txt_contact" id="txt_contact" value="<?php echo $contact; ?>" required />
            </td>
        </tr>
        <tr>
            <td>Address</td>
            <td>
                <textarea name="txt_address" id="txt_address" cols="45" rows="5" required><?php echo $address; ?></textarea>
            </td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="btn_submit" id="btn_submit" value="Update" />
            </td>
        </tr>
    </table>
</form>
</body>
</html>
