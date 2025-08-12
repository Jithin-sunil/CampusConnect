<?php
include("../Assets/Connection/Connection.php");

$cursname = "";
$cursid = "";
$depid = "";

if (isset($_POST['btn_submit'])) {
    $department = $_POST['sel_department'];
    $course = $_POST['txt_course'];
    $hid = $_POST['txt_hidden'];
    
    if ($hid == "") {
        $insQry = "INSERT INTO tbl_course(department_id, course_name) VALUES('" . $department . "','" . $course . "')";
        if ($Con->query($insQry)) {
            ?>
            <script>
                alert("Inserted Successfully");
                window.location = "Course.php";
            </script>
            <?php
        }
    } else {
        $updqry = "UPDATE tbl_course SET course_name='" . $course . "', department_id='" . $department . "' WHERE course_id='" . $hid . "'";
        if ($Con->query($updqry)) {
            ?>
            <script>
                alert("Updated Successfully");
                window.location = "Course.php";
            </script>
            <?php
        }
    }
}

if (isset($_GET['did'])) {
    $del = "DELETE FROM tbl_course WHERE course_id='" . $_GET['did'] . "'";
    if ($Con->query($del)) {
        ?>
        <script>
            alert("Deleted");
            window.location = "Course.php";
        </script>
        <?php
    }
}

if (isset($_GET['eid'])) {
    $selq = "SELECT * FROM tbl_course WHERE course_id='" . $_GET['eid'] . "'";
    $res = $Con->query($selq);
    $data = $res->fetch_assoc();
    $depid = $data['department_id'];
    $cursname = $data['course_name'];
    $cursid = $data['course_id'];
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Course Management</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
    <table width="400" border="1">
        <tr>
            <td>Department</td>
            <td>
                <select name="sel_department" id="sel_department">
                    <option value="">---select department---</option>
                    <?php
                    $sel = "select * from tbl_department";
                    $row = $Con->query($sel);
                    while ($data = $row->fetch_assoc()) {
                        $selected = ($depid == $data['department_id']) ? 'selected' : '';
                        ?>
                        <option value="<?php echo $data['department_id']; ?>" <?php echo $selected; ?>>
                            <?php echo $data['department_name']; ?>
                        </option>
                        <?php
                    }
                    ?>
                </select>
            </td>
        </tr>
        <tr>
            <td>Course</td>
            <td>
                <input type="hidden" name="txt_hidden" value="<?php echo $cursid; ?>" />
                <input type="text" name="txt_course" value="<?php echo $cursname; ?>" />
            </td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
            </td>
        </tr>
    </table>
</form>

<hr/>

<h3>Courses List</h3>
<table width="80%" border="1">
    <thead>
        <tr>
            <th>SINO</th>
            <th>Department</th>
            <th>Course</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 0;
        $sel = "select * from tbl_course c inner join tbl_department d on c.department_id=d.department_id";
        $row = $Con->query($sel);
        while ($data = $row->fetch_assoc()) {
            $i++;
            ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $data['department_name']; ?></td>
                <td><?php echo $data['course_name']; ?></td>
                <td>
                    <a href="Course.php?did=<?php echo $data['course_id']; ?>">Delete</a>
                    |
                    <a href="Course.php?eid=<?php echo $data['course_id']; ?>">Edit</a>
                </td>
            </tr>
            <?php
        }
        ?>
    </tbody>
</table>

</body>
</html>