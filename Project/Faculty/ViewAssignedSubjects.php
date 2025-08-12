<?php
session_start();
include("../Assets/Connection/Connection.php");


$faculty_id = $_SESSION['fid'];
$i = 0;

$selQuery = "SELECT *
             FROM tbl_assignsubject a
             INNER JOIN tbl_subject s ON a.subject_id = s.subject_id
             INNER JOIN tbl_course c ON s.course_id = c.course_id
             INNER JOIN tbl_department d ON c.department_id = d.department_id
             WHERE a.faculty_id = '" . $faculty_id . "'";

$result = $Con->query($selQuery);
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Assigned Subjects</title>
   
</head>

<body>
    <h2 align="center">My Assigned Subjects</h2>
    <table border="1">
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
            if ($result->num_rows > 0) {
                while ($data = $result->fetch_assoc()) {
                    $i++;
                    ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $data['department_name']; ?></td>
                        <td><?php echo $data['course_name']; ?></td>
                        <td><?php echo $data['subject_name']; ?></td>
                        <td>
                            <a href="AddNotes.php?subid=<?php echo $data['subject_id']; ?>">Add Notes</a>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                ?>
                <tr>
                    <td colspan="5" align="center">No subjects assigned yet.</td>
                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>
</body>
</html>
