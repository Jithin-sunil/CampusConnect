<?php
include("../Assets/Connection/Connection.php");
session_start();



if (isset($_POST['btn_submit'])) {
    $pswd = $_POST['txt_oldpassword'];
    $newpswd = $_POST['txt_newpassword'];
    $repswd = $_POST['txt_retypepassword'];

    $selqry = "SELECT user_password FROM tbl_user WHERE user_id='" . $_SESSION['uid'] . "'";
    $res = $Con->query($selqry);
    $data = $res->fetch_assoc();
    $olddbpswd = $data['user_password'];

    if ($olddbpswd != $pswd) {
        ?>
        <script>
            alert("Incorrect old password!");
            window.location = "ChangePassword.php";
        </script>
        <?php
    }
    else if ($newpswd != $repswd) {
        ?>
        <script>
            alert("New passwords do not match!");
            window.location = "ChangePassword.php";
        </script>
        <?php
    }
    else {
        $upqry = "UPDATE tbl_user SET user_password='" . $newpswd . "' WHERE user_id='" . $_SESSION['uid'] . "'";
        if ($Con->query($upqry)) {
            ?>
            <script>
                alert("Password updated successfully!");
                window.location = "MyProfile.php";
            </script>
            <?php
        } else {
            ?>
            <script>
                alert("An error occurred during password update.");
                window.location = "ChangePassword.php";
            </script>
            <?php
        }
    }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Change Password</title>
</head>

<body>
<h2 align="center">Change Password</h2>
<form name="form1" method="post" action="">
    <table width="400" border="1" align="center">
        <tr>
            <td>Old Password</td>
            <td>
                <input type="password" name="txt_oldpassword" id="txt_oldpassword" required>
            </td>
        </tr>
        <tr>
            <td>New Password</td>
            <td>
                <input type="password" name="txt_newpassword" id="txt_newpassword" required>
            </td>
        </tr>
        <tr>
            <td>Re-Type Password</td>
            <td>
                <input type="password" name="txt_retypepassword" id="txt_retypepassword" required>
            </td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="btn_submit" id="btn_submit" value="Change Password">
                <input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" onclick="window.location.href='MyProfile.php'">
            </td>
        </tr>
    </table>
</form>
</body>
</html>
