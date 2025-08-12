<?php
include("../Assets/Connection/Connection.php");
session_start();

$postid = $_GET['pid'];

$sel = "select * from tbl_post where post_id = '$postid'";
$res = $Con->query($sel);
$post = $res->fetch_assoc();


if (isset($_POST['btn_submit'])) {
    $details = $_POST['txt_details'];
    $studentId = $_SESSION['uid']; 
    
    $ins = "INSERT INTO tbl_comment (post_id, student_id, coment_details)
            VALUES('".$postid."', '".$studentId."', '".$details."')";
    
    if ($Con->query($ins)) { 
        ?>
        <script>
        alert("Inserted Successfully");
        window.location = "Comment.php?pid=<?php echo $postid; ?>";
        </script>
        <?php
    } else {
        ?>
        <script>
        alert("Error inserting comment.");
        window.location = "Comment.php?pid=<?php echo $postid; ?>";
        </script>
        <?php
    }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Add Comment</title>
</head>

<body>
<h2 align="center">Comment</h2>
<p>&nbsp;</p>

<?php if ($post) { ?>
    <h3 align="center">Post Details</h3>
    <table width="400" border="1" align="center">
        <tr>
            <td>Description</td>
            <td><?php echo $post['post_description']; ?></td>
        </tr>
        <tr>
            <td>File</td>
            <td><img src="../Assets/Files/UserPosts/<?php echo $post['post_file']; ?>" width="150" height="150" alt="Post File"></td>
        </tr>
    </table>
<?php } ?>

<p>&nbsp;</p>
<form id="form1" name="form1" method="post" action="">
    <table width="400" border="1" align="center">
        <tr>
            <td>Details</td>
            <td>
                <textarea name="txt_details" id="txt_details" cols="45" rows="5"></textarea>
            </td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
            </td>
        </tr>
    </table>
</form>

<h3 align="center">Comments</h3>
<table width="400" border="1" align="center">
    <thead>
        <tr>
            <th>SINO</th>
            <th>Student</th>
            <th>Comment</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 0;
        $sel_comments = "SELECT c.*, s.student_name FROM tbl_comment c INNER JOIN tbl_student s ON c.student_id = s.student_id WHERE c.post_id = '$postid'";
        $res_comments = $Con->query($sel_comments);

        if ($res_comments->num_rows > 0) {
            while($comment_data = $res_comments->fetch_assoc()) {
                $i++;
                ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $comment_data['student_name']; ?></td>
                    <td><?php echo $comment_data['coment_details']; ?></td>
                </tr>
                <?php
            }
        } else {
            ?>
            <tr>
                <td colspan="3" align="center">No comments yet.</td>
            </tr>
            <?php
        }
        ?>
    </tbody>
</table>

</body>
</html>
