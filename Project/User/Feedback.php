<?php
session_start();
include("../Assets/Connection/connection.php");

if (isset($_POST['btn_submit'])) {
    $content = $_POST['txt_content'];
    $ins = "INSERT INTO tbl_feedback (feedback_content, student_id) values ('" . $content . "','" . $_SESSION['uid'] . "')";
    if ($Con->query($ins)) {
        ?>
        <script>
            alert("Feedback Submitted Successfully");
            window.location = "Feedback.php";
        </script>
        <?php
    } else {
        ?>
        <script>
            alert("Failed to submit feedback.");
            window.location = "Feedback.php";
        </script>
        <?php
    }
}

if (isset($_GET['did'])) {
    $del = "DELETE FROM tbl_feedback WHERE feedback_id='" . $_GET['did'] . "'";
    if ($Con->query($del)) {
        ?>
        <script>
            alert("Deletion Successful");
            window.location = "Feedback.php";
        </script>
        <?php
    } else {
        ?>
        <script>
            alert("Deletion Failed.");
            window.location = "Feedback.php";
        </script>
        <?php
    }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Feedback</title>
</head>

<body>
<h2 align="center">Submit Feedback</h2>
<form id="form1" name="form1" method="post" action="">
    <table width="400" border="1" align="center">
        <tr>
            <th scope="row">Content</th>
            <td>
                <textarea name="txt_content" id="txt_content" cols="45" rows="5" required></textarea>
            </td>
        </tr>
        <tr>
            <td colspan="2" align="center" scope="row">
                <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
            </td>
        </tr>
    </table>
</form>
<br>
<h2 align="center">My Feedback</h2>
<table width="400" border="1" align="center">
    <thead>
        <tr>
            <th scope="col">Sl No</th>
            <th scope="col">Content</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sel = "SELECT * FROM tbl_feedback WHERE student_id='" . $_SESSION['uid'] . "' ORDER BY feedback_id DESC";
        $row = $Con->query($sel);
        $i = 0;
        if ($row->num_rows > 0) {
            while ($data = $row->fetch_assoc()) {
                $i++;
        ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $data['feedback_content']; ?></td>
            <td><a href="Feedback.php?did=<?php echo $data['feedback_id']; ?>" onclick="return confirm('Are you sure you want to delete this feedback?')">Delete</a></td>
        </tr>
        <?php
            }
        } else {
            ?>
            <tr>
                <td colspan="3" align="center">No feedback submitted yet.</td>
            </tr>
            <?php
        }
        ?>
    </tbody>
</table>
</body>
</html>
