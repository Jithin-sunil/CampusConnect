<?php
include ("../Assets/Connection/Connection.php");

if (isset($_POST['btn_submit'])) {
    $reply = $_POST['txt_reply'];
    $upd = "UPDATE tbl_complaint SET complaint_reply = '" . $reply . "', complaint_status = '1' WHERE complaint_id = '" . $_GET['replyid'] . "'";
    
    if ($Con->query($upd)) {
        ?>
        <script>
            alert("Update successful");
            window.location = "ViewComplaint.php";
        </script>
        <?php
    }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Reply to Complaint</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
    <table width="200" border="1">
        <tr>
            <td>Reply</td>
            <td>
                <textarea name="txt_reply" id="txt_reply" cols="45" rows="5"></textarea>
            </td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
                <input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" onclick="window.location.href='ViewComplaint.php'" />
            </td>
        </tr>
    </table>
</form>
</body>
</html>