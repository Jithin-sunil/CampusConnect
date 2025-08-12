<?php
include("../Assets/Connection/Connection.php");
session_start();


$sel = "SELECT * FROM tbl_announcement ORDER BY announcement_date DESC";
$res = $Con->query($sel);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>View Announcements</title>
</head>

<body>
<h2 align="center">Announcements</h2>
<form id="form1" name="form1" method="post" action="">
    <table width="600" border="1" align="center">
        <thead>
            <tr>
                <th>SINO</th>
                <th>Title</th>
                <th>Content</th>
                <th>Poster</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 0;
            if ($res->num_rows > 0) {
                while ($data = $res->fetch_assoc()) {
                    $i++; 
                    ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $data['announcement_title']; ?></td>
                        <td><?php echo $data['announcement_content']; ?></td>
                        <td><img src="../Assets/Files/Admin/<?php echo $data['announcement_poster']; ?>" alt="Announcement Poster" width="150" height="150" /></td>
                        <td><?php echo $data['announcement_date']; ?></td>
                    </tr>
                    <?php
                }
            } else {
                ?>
                <tr>
                    <td colspan="5" align="center">No announcements found.</td>
                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>
</form>
</body>
</html>
