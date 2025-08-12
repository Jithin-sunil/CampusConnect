<?php
include("../Assets/Connection/Connection.php");
session_start(); 

if (isset($_POST['btn_submit'])) {
    $description = $_POST['txt_description'];
    $file = $_FILES['file_file']['name'];
    $tempfile = $_FILES['file_file']['tmp_name'];
    
    move_uploaded_file($tempfile, "../Assets/Files/UserPosts/".$file);
 
    $insert = "INSERT INTO tbl_post (post_description, post_file, student_id) 
               VALUES('".$description."', '".$file."', '".$_SESSION['uid']."')";

    if ($Con->query($insert)) 
    { 
        ?>
        <script>
        alert("Inserted Successfully");
        window.location="AddPost.php";
        </script>
        <?php
    }
}

if (isset($_GET['did'])) {
    $delete_id = $_GET['did'];
    $student_id_to_delete = $_GET['sid'];

    if ($student_id_to_delete == $_SESSION['uid']) {
        $delete = "DELETE FROM tbl_post WHERE post_id = '".$delete_id."'";
        if ($Con->query($delete)) {
            ?>
            <script>
            alert("Deleted");
            window.location="AddPost.php";
            </script>
            <?php
        }
    } else {
        ?>
        <script>
        alert("You are not authorized to delete this post.");
        window.location="AddPost.php";
        </script>
        <?php
    }
}

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Add Post</title>
</head>

<body>
<h1 align="center">Add Post</h1>
<form method="post" enctype="multipart/form-data">
    <table border="1" align="center">
        <tr>
            <td>Description</td>
            <td><textarea name="txt_description" id="txt_description" rows="4" cols="40"></textarea></td>
        </tr>
        <tr>
            <td>File</td>
            <td><input type="file" name="file_file" id="file_file"></td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="btn_submit" value="Submit">
            </td>
        </tr>
    </table>
</form>

<h2 align="center">View Posts</h2>
<table border="1" align="center">
    <thead>
        <tr>
            <th>SINO</th>
            <th>Description</th>
            <th>File</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
<?php
$i = 0;
$sel = "SELECT * FROM tbl_post WHERE student_id = '".$_SESSION['uid']."'";
$row = $Con->query($sel);
while($data = $row->fetch_assoc()) {
    $i++; 
?>
    <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $data['post_description']; ?></td>
        <td>
            <?php if (!empty($data['post_file'])) { ?>
                <a href="../Assets/Files/UserPosts/<?php echo $data['post_file']; ?>" target="_blank">View File</a>
            <?php } else { echo "No File"; } ?>
        </td>
        <td>
            <a href="AddPost.php?did=<?php echo $data['post_id']; ?>&sid=<?php echo $data['student_id']; ?>" onclick="return confirm('Delete this post?')">Delete</a>
        </td>
    </tr>
<?php } ?>
    </tbody>
</table>
</body>
</html>
