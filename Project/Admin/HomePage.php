<?php
session_start();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<a href="../Guest/Login.php">Logout</a>
<table width="200" border="1">
  <tr>
    <td>Welcome ::<?php echo $_SESSION["aname"]?></td>
  </tr>
  <tr>
    <td><a href="Registration.php">AdminRegistation</a></td>
  </tr>
  <tr>
     <td><a href="ViewPost.php">ViewPost</a></td>
  </tr>
  <tr>
    <td><a href="ViewFaculty.php">ViewFaculty</a></td>
  </tr>
  <tr>
   <td><a href="ViewComplaint.php">ViewComplaint</a></td>
  </tr>
  <tr>
    <td><a href="UserList.php">UserList</a></td>
  </tr>
  <tr>
    <td><a href="UserComplaint.php">UserComplaint</a></td>
  </tr>
  <tr>
    <td><a href="Subject.php">Subject</a></td>
  </tr>
  <tr>
    <td><a href="Student.php">Student</a></td>
  </tr>
  <tr>
    <td><a href="FacultyStatus.php">FacultyStatus</a></td>
  </tr>
  <tr>
    <td><a href="FacultyList.php">FacultyList</a></td>
  </tr>
  <tr>
    <td><a href="Department.php">Department</a></td>
  </tr>
  <tr>
    <td><a href="Course.php">Course</a></td>
  </tr>
  <tr>
    <td><a href="AssignSubject.php">AssignSubject</a></td>
  </tr>
  <tr>
    <td><a href="Announcement.php">Announcement</a></td>
  </tr>
  <tr>
    <td><a href="ChatGroup.php">ChatGroup</a></td>
  </tr>
  <tr>
    <td><a href="ViewFeedback.php">ViewFeedback</a></td>
  </tr>
 
</table>
</body>
</html>