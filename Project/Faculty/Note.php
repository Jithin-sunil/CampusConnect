<?php
include("../Assets/Connection/Connection.php");
session_start();


if (isset($_POST['btn_submit'])) {
    $subject_id = $_POST['sel_subject'];
    $note_title = $_POST['txt_title'];
    $file_name = $_FILES['file_file']['name'];
    $temp_name = $_FILES['file_file']['tmp_name'];
    
    $upload_dir = "../Assets/Files/FacultyPhotos/FacultyFile/";
    move_uploaded_file($temp_name, $upload_dir . $file_name);

    $insQry = "INSERT INTO tbl_note(note_title, note_file, subject_id, faculty_id) VALUES ('" . $note_title . "','" . $file_name . "','" . $subject_id . "','" . $_SESSION['fid'] . "')";
    if ($Con->query($insQry)) {
        ?>
        <script>
            alert("Note Inserted Successfully");
            window.location = "Note.php";
        </script>
        <?php
    }
}

if (isset($_GET['did'])) {
    $note_id = $_GET['did'];
    $del = "DELETE FROM tbl_note WHERE note_id='" . $note_id . "'";
    if ($Con->query($del)) {
        ?>
        <script>
            alert("Note Deleted");
            window.location = "Note.php";
        </script>
        <?php
    }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Manage Notes</title>
</head>
<body>
<h1 align="center">NOTES</h1>
<form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
    <table width="400" border="1">
        <tr>
            <td>Department</td>
            <td>
                <select name="sel_department" id="sel_department" onChange="getcourse(this.value)">
                    <option>---select department---</option>
                    <?php
                    $sel = "SELECT * FROM tbl_department";
                    $row = $Con->query($sel);
                    while ($data = $row->fetch_assoc()) {
                        ?>
                        <option value="<?php echo $data['department_id']; ?>">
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
                <select name="sel_course" id="sel_course" onChange="getsubject(this.value)">
                    <option>---select course---</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>Subject</td>
            <td>
                <select name="sel_subject" id="sel_subject">
                    <option>---select subject---</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>Title</td>
            <td>
                <input type="text" name="txt_title" id="txt_title" required />
            </td>
        </tr>
        <tr>
            <td>File</td>
            <td>
                <input type="file" name="file_file" id="file_file" required />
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

<h3 align="center">Uploaded Notes</h3>
<table width="100%" border="1">
    <thead>
        <tr>
            <th>SINO</th>
            <th>Department</th>
            <th>Course</th>
            <th>Subject</th>
            <th>Title</th>
            <th>File</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 0;
        $sel = "SELECT *
                FROM tbl_note n 
                INNER JOIN tbl_subject s ON s.subject_id = n.subject_id 
                INNER JOIN tbl_course c ON c.course_id = s.course_id 
                INNER JOIN tbl_department d ON d.department_id = c.department_id
                WHERE n.faculty_id = '" . $_SESSION['fid'] . "'";
        
        $row = $Con->query($sel);
        while ($data = $row->fetch_assoc()) {
            $i++;
        ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $data['department_name']; ?></td>
            <td><?php echo $data['course_name']; ?></td>
            <td><?php echo $data['subject_name']; ?></td>
            <td><?php echo $data['note_title']; ?></td>
            <td><a href="../Assets/Files/FacultyPhotos/FacultyFile/<?php echo $data['note_file']; ?>" target="_blank">Download File</a></td>
            <td><a href="Note.php?did=<?php echo $data['note_id']; ?>">Delete</a></td>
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

    function getsubject(did) {
        $.ajax({
            url: "../Assets/AjaxPages/AjaxSubject.php?did=" + did,
            success: function (result) {
                $("#sel_subject").html(result);
            }
        });
    }
</script>
</html>
