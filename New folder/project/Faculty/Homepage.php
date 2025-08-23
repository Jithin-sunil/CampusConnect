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
    <td>Welcome ::<?php echo $_SESSION["fname"]?></td>
  </tr>
  <tr>
     <td><a href="MyProfile.php">MyProfile</a></td>
  </tr>
  <tr>
    <td><a href="ViewAssignedSubjects.php">My Subjects</a></td>
  </tr>
  <tr>
   <td><a href="AddAssignment.php">AddAssignment</a></td>
  </tr>
</table>
</body>
</html>