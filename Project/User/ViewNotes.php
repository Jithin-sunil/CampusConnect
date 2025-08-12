<?php
include("../Assets/Connection/Connection.php");
session_start();

$sel = "SELECT *
        FROM tbl_note n 
        INNER JOIN tbl_faculty f ON n.faculty_id = f.faculty_id 
        INNER JOIN tbl_department d ON f.department_id = d.department_id 
        INNER JOIN tbl_subject s ON n.subject_id = s.subject_id 
        INNER JOIN tbl_course c ON s.course_id = c.course_id";

$row = $Con->query($sel);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View Notes</title>
</head>

<body>
<h1 align="center">VIEW NOTES</h1>
<form id="form1" name="form1" method="post" action="">
    <table width="1000" border="1" align="center">
        <thead>
            <tr>
                <th>SINO</th>
                <th>Faculty</th>
                <th>Department</th>
                <th>Course</th>
                <th>Subject</th>
                <th>Title</th>
                <th>File</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 0;
            if ($row->num_rows > 0) {
                while ($data = $row->fetch_assoc()) {
                    $i++; 
                    ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $data['faculty_name']; ?></td>
                        <td><?php echo $data['department_name']; ?></td>
                        <td><?php echo $data['course_name']; ?></td>
                        <td><?php echo $data['subject_name']; ?></td>
                        <td><?php echo $data['note_title']; ?></td>
                        <td>
                            <a href="../Assets/Files/FacultyPhotos/FacultyFile/<?php echo $data['note_file']; ?>" target="_blank">Download File</a>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                ?>
                <tr>
                    <td colspan="7" align="center">No notes available.</td>
                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>
</form>
</body>
</html>
