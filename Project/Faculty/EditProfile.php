<?php
session_start();
include("../Assets/Connection/Connection.php");


$name = "";
$email = "";
$contact = "";
$address = "";

$selqry = "SELECT * FROM tbl_faculty WHERE faculty_id='" . $_SESSION['fid'] . "'";
$res = $Con->query($selqry);
if ($res->num_rows > 0) {
    $data = $res->fetch_assoc();
    $name = $data['faculty_name'];
    $email = $data['faculty_email'];
    $contact = $data['faculty_contact'];
    $address = $data['faculty_address'];
}

if (isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $email = $_POST['txt_email'];
    $contact = $_POST['txt_contact'];
    $address = $_POST['txt_address'];
    
    $upd = "UPDATE tbl_faculty SET faculty_name='".$name."', faculty_email='".$email."', faculty_contact='".$contact."', faculty_address='".$address."' WHERE faculty_id='".$_SESSION['fid']."'";
    
    if ($Con->query($upd)) {
        ?>
        <script>
            alert("Update successful");
            window.location="MyProfile.php";
        </script>
        <?php
    } else {
        ?>
        <script>
            alert("Update failed");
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
<title>Edit Faculty Profile</title>
</head>

<body>
<h2 align="center">Edit Profile</h2>
<form id="form1" name="form1" method="post" action="">
    <table width="400" border="1" align="center">
        <tr>
            <td>Name</td>
            <td>
                <input type="text" name="txt_name" id="txt_name" value="<?php echo $name; ?>" />
            </td>
        </tr>
        <tr>
            <td>Email</td>
            <td>
                <input type="text" name="txt_email" id="txt_email" value="<?php echo $email; ?>" />
            </td>
        </tr>
        <tr>
            <td>Contact</td>
            <td>
                <input type="text" name="txt_contact" id="txt_contact" value="<?php echo $contact; ?>" />
            </td>
        </tr>
        <tr>
            <td>Address</td>
            <td>
                <textarea name="txt_address" id="txt_address" cols="45" rows="5"><?php echo $address; ?></textarea>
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
