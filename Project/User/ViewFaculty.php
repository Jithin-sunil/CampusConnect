<?php
include ("../Assets/Connection/Connection.php");
session_start();
$student_id = $_SESSION['uid']; 

$student_query = "SELECT * FROM tbl_student s inner join tbl_course c on s.course_id=c.course_id
                  INNER JOIN tbl_department d on c.department_id = d.department_id WHERE student_id = $student_id";
$student_result = $Con->query($student_query);
$student_data = $student_result->fetch_assoc();
$deptId = $student_data['department_id'];

$faculty_query = "SELECT * FROM tbl_faculty WHERE department_id = $deptId";
$faculty_result = $Con->query($faculty_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Faculty for Student's Course</title>
</head>
<body>
    <h2>Faculty List</h2>
    <table border="1">
        <tr>
            <th>SINO</th>
            <th>Name</th>
            <th>Email</th>
            <th>Contact</th>
            <th>Photo</th>
            <th>Department</th>
            <th>Action</th>
        </tr>
        <?php
        $i = 1;
        while ($row = $faculty_result->fetch_assoc()) {
        ?>
        <tr>
            <td><?php echo  $i++; ?></td>
            <td><?php echo  $row['faculty_name']; ?></td>
            <td><?php echo  $row['faculty_email']; ?></td>
            <td><?php echo  $row['faculty_contact']; ?></td>
            <td><img src="../Assets/Files/FacultyPhotos/FacultyPhoto/<?php echo  $row['faculty_photo']; ?>" width="50" /></td>
            <td><?php echo  $row['department_id']; ?></td>
            <td><a href="Chat.php?fid=<?php echo  $row['faculty_id']; ?>">Chat</a></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
