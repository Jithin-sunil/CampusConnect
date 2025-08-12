<?php
include("../Assets/Connection/Connection.php");

if (isset($_GET['did'])) {
    $del = "DELETE FROM tbl_pollchoice WHERE pollchoice_id = '" . $_GET['did'] . "'";
    $Con->query($del);
    ?>
    <script>
        alert("Deleted Successfully");
        window.location = "PollChoice.php?hid=<?php echo $_GET['hid'] ?>";
    </script>
    <?php
}
if (isset($_POST['btn_submit'])) {
    $choice = $_POST['txt_choice'];
    if (isset($_GET['hid'])) {
        $insQry = "INSERT INTO tbl_pollchoice(pollchoice_value, pollhead_id) VALUES ('" . $choice . "','" . $_GET['hid'] . "')";
        if ($Con->query($insQry)) {
            ?>
            <script>
                alert("Inserted Successfully");
                window.location = "PollChoice.php?hid=<?php echo $_GET['hid'] ?>";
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
    <title>Poll Choices</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
    <table width="200" border="1">
        <tr>
            <td>Choice</td>
            <td>
                <input type="text" name="txt_choice" id="txt_choice" required />
            </td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
            </td>
        </tr>
    </table>
</form>

<p>&nbsp;</p>

<table width="200" border="1">
    <thead>
        <tr>
            <th>SINO</th>
            <th>Choice</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 0;
        if (isset($_GET['hid'])) {
            $sel = "SELECT * FROM tbl_pollchoice WHERE pollhead_id = '" . $_GET['hid'] . "'";
            $row = $Con->query($sel);
            while ($data = $row->fetch_assoc()) {
                $i++;
                ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $data['pollchoice_value']; ?></td>
                    <td>
                        <a href="PollChoice.php?did=<?php echo $data['pollchoice_id']; ?>&hid=<?php echo $_GET['hid']; ?>">Delete</a>
                    </td>
                </tr>
                <?php
            }
        }
        
        ?>
    </tbody>
</table>

</body>
</html>