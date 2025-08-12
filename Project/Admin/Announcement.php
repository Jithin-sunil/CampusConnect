<?php
include("../Assets/Connection/Connection.php");

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_announcement WHERE announcement_id = '" . $_GET['did'] . "'";
    if($Con->query($delQry))
    {
        ?>
        <script>
            alert("Deleted Successfully");
            window.location = "Announcement.php";
        </script>
        <?php
    } 
    
}

if (isset($_POST['btn_submit'])) {
    $title = $_POST['txt_title'];
    $content = $_POST['txt_content'];
    $poster = $_FILES['file_poster']['name'];
    $temp = $_FILES['file_poster']['tmp_name'];
    move_uploaded_file($temp, "../Assets/Files/Announcements/" . $poster);
    
    $insQry = "INSERT INTO tbl_announcement(announcement_title, announcement_content, announcement_poster, announcement_date) VALUES ('" . $title . "','" . $content . "','" . $poster . "',curdate())";
    
    if ($Con->query($insQry)) {
        ?>
        <script>
            alert("Inserted Successfully");
            window.location = "Announcement.php";
        </script>
        <?php
    } else {
        ?>
        <script>
            alert("Error inserting data");
        </script>
        <?php
    }
}

$selQry = "SELECT * FROM tbl_announcement ORDER BY announcement_date DESC";
$result = $Con->query($selQry);

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Announcements</title>
</head>
<body>

    <form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
        <table width="400" border="1">
            <tr>
                <td>Title</td>
                <td><input type="text" name="txt_title" id="txt_title" required /></td>
            </tr>
            <tr>
                <td>Content</td>
                <td><textarea name="txt_content" id="txt_content" required></textarea></td>
            </tr>
            <tr>
                <td>Poster</td>
                <td><input type="file" name="file_poster" id="file_poster" required /></td>
            </tr>
            <tr>
                <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
            </tr>
        </table>
    </form>

    <h3>Announcements </h3>
    <table width="80%" border="1">
        <thead>
            <tr>
                <th>Title</th>
                <th>Content</th>
                <th>Poster</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    ?>
                    <tr>
                        <td><?php echo $row['announcement_title']; ?></td>
                        <td><?php echo $row['announcement_content']; ?></td>
                        <td><img src="../Assets/Files/Announcements/<?php echo $row['announcement_poster']; ?>" width="150" height="150" alt="Announcement Poster"></td>
                        <td><?php echo $row['announcement_date']; ?></td>
                        <td><a href="Announcement.php?did=<?php echo $row['announcement_id']; ?>">Delete</a></td>
                    </tr>
                    <?php
                }
            } else {
                ?>
                <tr>
                    <td colspan="5">No announcements found.</td>
                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>

</body>
</html>