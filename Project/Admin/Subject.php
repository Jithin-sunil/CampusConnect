<?php
include("../Assets/Connection/Connection.php");

$subname = "";
$subid = "";
$corid = "";
$depid = "";

if (isset($_GET['did'])) {
    $del = "DELETE FROM tbl_subject WHERE subject_id='" . $_GET['did'] . "'";
    if ($Con->query($del)) {
        ?>
        <script>
            alert("Deleted");
            window.location = "Subject.php";
        </script>
        <?php
    }
}

if (isset($_GET['eid'])) {
    $selq = "SELECT * FROM tbl_subject s INNER JOIN tbl_course c ON s.course_id = c.course_id WHERE subject_id='" . $_GET['eid'] . "'";
    $res = $Con->query($selq);
    $data = $res->fetch_assoc();
    $depid = $data['department_id'];
    $corid = $data['course_id'];
    $subname = $data['subject_name'];
    $subid = $data['subject_id'];
}

if (isset($_POST['btn_submit'])) {
    $course = $_POST['sel_course'];
    $subject = $_POST['txt_subject'];
    $hid = $_POST['txt_hidden'];

    if ($hid == "") {
        $insQry = "INSERT INTO tbl_subject(course_id, subject_name) VALUES('" . $course . "','" . $subject . "')";
        if ($Con->query($insQry)) {
            ?>
            <script>
                alert("Inserted Successfully");
                window.location = "Subject.php";
            </script>
            <?php
        }
    } else {
        $updqry = "UPDATE tbl_subject SET course_id='" . $course . "', subject_name='" . $subject . "' WHERE subject_id='" . $hid . "'";
        if ($Con->query($updqry)) {
            ?>
            <script>
                alert("Updated Successfully");
                window.location = "Subject.php";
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
<title>Subject Management</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
    <input type="hidden" name="txt_hidden" value="<?php echo $subid; ?>" />
    <table width="400" border="1">
        <tr>
            <td>Department</td>
            <td>
                <select name="sel_department" id="sel_department" onChange="getcourse(this.value)">
                    <option value="">---select department---</option>
                    <?php
                    $sel = "SELECT * FROM tbl_department";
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
                <select name="sel_course" id="sel_course">
                    <option value="">---select course---</option>
                    <?php
                    if ($corid != "") {
                        $sel = "SELECT * FROM tbl_course WHERE department_id='" . $depid . "'";
                        $row = $Con->query($sel);
                        while ($data = $row->fetch_assoc()) {
                            $selected = ($corid == $data['course_id']) ? 'selected' : '';
                            ?>
                            <option value="<?php echo $data['course_id']; ?>" <?php echo $selected; ?>>
                                <?php echo $data['course_name']; ?>
                            </option>
                            <?php
                        }
                    }
                    ?>
                </select>
            </td>
        </tr>
        <tr>
            <td>Subject</td>
            <td>
                <input type="text" name="txt_subject" value="<?php echo $subname; ?>" />
            </td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
            </td>
        </tr>
    </table>
</form>

<br>

<table width="600" border="1">
    <thead>
        <tr>
            <th>SINO</th>
            <th>Department</th>
            <th>Course</th>
            <th>Subject</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 0;
        $sel = "SELECT * FROM tbl_subject s INNER JOIN tbl_course c ON s.course_id=c.course_id INNER JOIN tbl_department d ON c.department_id=d.department_id";
        $row = $Con->query($sel);
        while ($data = $row->fetch_assoc()) {
            $i++;
        ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $data['department_name']; ?></td>
            <td><?php echo $data['course_name']; ?></td>
            <td><?php echo $data['subject_name']; ?></td>
            <td>
                <a href="Subject.php?did=<?php echo $data['subject_id']; ?>">Delete</a> |
                <a href="Subject.php?eid=<?php echo $data['subject_id']; ?>">Edit</a>
            </td>
        </tr>
        <?php
        }
        ?>
    </tbody>
</table>

</body>
<script src="../Assets/JQ/jQuery.js"></script>
<script>
    function getcourse(did) {
        $.ajax({
            url: "../Assets/AjaxPages/AjaxCourse.php?did=" + did,
            success: function (result) {
                $("#sel_course").html(result);
            }
        });
    }
</script>
</html>