<?php
include("../Assets/Connection/Connection.php");

if (isset($_GET['pid'])) {
    $delQry = "DELETE FROM tbl_chatgroup WHERE chatgroup_id = '" . $_GET['pid'] . "'";
    if($Con->query($delQry))
    {
        ?>
        <script>
            alert("Deleted Successfully");
            window.location = "ChatGroup.php";
        </script>
        <?php
    }
    
}

if (isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $bio = $_POST['txt_bio'];
    $department = $_POST['sel_department'];
    
    $insQry = "insert into tbl_chatgroup(chatgroup_name,chatgroup_bio,department_id)values('".$name."','".$bio."','".$department."')";
    if ($Con->query($insQry)) {
        ?>
        <script>
            alert("Registered Successfully");
            window.location = "ChatGroup.php";
        </script>
        <?php
    }
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Chat Group</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
    <table width="200" border="1">
        <tr>
            <td>Name</td>
            <td><label for="txt_name"></label>
                <input type="text" name="txt_name" id="txt_name" /></td>
        </tr>
        <tr>
            <td>Bio</td>
            <td><label for="txt_bio"></label>
                <input type="text" name="txt_bio" id="txt_bio" /></td>
        </tr>
        <tr>
            <td>Department</td>
            <td><label for="sel_department"></label>
                <select name="sel_department" id="sel_department">
                    <option>---select Department---</option>
                    <?php
                    $sel = "select * from tbl_department";
                    $row = $Con->query($sel);
                    while ($data = $row->fetch_assoc()) {
                        ?>
                        <option value="<?php echo $data['department_id']; ?>">
                            <?php echo $data['department_name']; ?>
                        </option>
                        <?php
                    }
                    ?>
                </select></td>
        </tr>
        <tr>
            <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
        </tr>
    </table>
</form>
<table width="200" border="1">
    <thead>
        <tr>
            <td>SINO</td>
            <td>Name</td>
            <td>Bio</td>
            <td>Department</td>
            <td>Action</td>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 0;
        $sel = "select * from tbl_chatgroup cg inner join tbl_department d on cg.department_id=d.department_id";
        $row = $Con->query($sel);
        while ($data = $row->fetch_assoc()) {
            ?>
            <tr>
                <td><?php echo ++$i; ?></td>
                <td><?php echo $data['chatgroup_name']; ?></td>
                <td><?php echo $data['chatgroup_bio']; ?></td>
                <td><?php echo $data['department_name']; ?></td>
                <td>
                    <a href="ChatGroup.php?pid=<?php echo $data['chatgroup_id']; ?>">Delete</a>
                </td>
            </tr>
            <?php
        }
        ?>
    </tbody>
</table>
</body>
</html>