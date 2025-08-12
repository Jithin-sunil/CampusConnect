<?php
include("../Assets/Connection/Connection.php");
session_start();


if (isset($_POST['btn_submit'])) {
    $subject = $_POST['txt_subject'];
    $complaint = $_POST['txt_complaint'];
    $insQry = "INSERT INTO tbl_complaint(complaint_title, complaint_content, student_id) VALUES ('" . $subject . "','" . $complaint . "','" . $_SESSION['uid'] . "')";
    if ($Con->query($insQry)) {
        ?>
        <script>
            alert("Complaint Posted Successfully");
            window.location = "PostComplaint.php";
        </script>
        <?php
    }
}

if (isset($_GET['did'])) {
    $complaint_id_to_delete = $_GET['did'];
    $student_id_to_delete = $_GET['sid'];

    if ($student_id_to_delete == $_SESSION['uid']) {
        $del = "DELETE FROM tbl_complaint WHERE complaint_id = '" . $complaint_id_to_delete . "'";
        if ($Con->query($del)) {
            ?>
            <script>
                alert("Complaint Deleted");
                window.location = "PostComplaint.php";
            </script>
            <?php
        }
    } else {
        ?>
        <script>
            alert("You are not authorized to delete this complaint.");
            window.location = "PostComplaint.php";
        </script>
        <?php
    }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Post Complaint</title>
</head>
<body>
<h2 align="center">Post a Complaint</h2>
<form id="form1" name="form1" method="post" action="">
    <table width="400" border="1" align="center">
        <tr>
            <td>Subject</td>
            <td>
                <input type="text" name="txt_subject" id="txt_subject" required />
            </td>
        </tr>
        <tr>
            <td>Complaint</td>
            <td>
                <textarea name="txt_complaint" id="txt_complaint" cols="45" rows="5" required></textarea>
            </td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
                <input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" onclick="window.location.href='HomePage.php'" />
            </td>
        </tr>
    </table>
</form>

<h2 align="center">My Complaints</h2>
<table width="600" border="1" align="center">
    <thead>
        <tr>
            <th>SINO</th>
            <th>Subject</th>
            <th>Complaint</th>
            <th>Reply</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 0;
        $selqry = "SELECT * FROM tbl_complaint WHERE student_id = '" . $_SESSION['uid'] . "' ORDER BY complaint_id DESC";
        $row = $Con->query($selqry);

        if ($row->num_rows > 0) {
            while ($data = $row->fetch_assoc()) {
                $i++;
                ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $data['complaint_title']; ?></td>
                    <td><?php echo $data['complaint_content']; ?></td>
                    <td><?php echo $data['complaint_reply'] ? $data['complaint_reply'] : 'Pending'; ?></td>
                    <td>
                        <a href="PostComplaint.php?did=<?php echo $data['complaint_id']; ?>&sid=<?php echo $data['student_id']; ?>" onclick="return confirm('Are you sure you want to delete this complaint?')">Delete</a>
                    </td>
                </tr>
                <?php
            }
        } else {
            ?>
            <tr>
                <td colspan="5" align="center">No complaints posted yet.</td>
            </tr>
            <?php
        }
        ?>
    </tbody>
</table>
</body>
</html>
