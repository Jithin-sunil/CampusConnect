<?php
include ("../Assets/Connection/Connection.php");
session_start();
$faculty_id = $_SESSION['fid'];

$faculty_query = "SELECT * FROM tbl_faculty WHERE faculty_id = $faculty_id";
$faculty_result = $Con->query($faculty_query);
$faculty_data = $faculty_result->fetch_assoc();
$department_id = $faculty_data['department_id'];

$student_query = "SELECT * FROM tbl_student s inner join tbl_course c on s.course_id = c.course_id 
            inner join tbl_department d on c.department_id = d.department_id where c.department_id ='".$department_id."' ";
$student_result = $Con->query($student_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Students for Faculty</title>
</head>
<body>
    <h2>Student List</h2>
    <table border="1">
        <tr>
            <th>SINO</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Action</th>
        </tr>
        <?php
        $i = 1;
        while ($row = $student_result->fetch_assoc()) {
        ?>
        <tr>
            <td><?php print $i++; ?></td>
            <td><?php print $row['student_name']; ?></td>
            <td><?php print $row['student_email']; ?></td>
            <td><?php print $row['course_name']; ?></td>
            <td><a href="Chat.php?sid=<?php print $row['student_id']; ?>">Chat</a></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
