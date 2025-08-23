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
    <td>Welcome ::<?php echo $_SESSION["uname"]?></td>
  </tr>
  <tr>
     <td><a href="ViewPost.php">ViewPost</a></td>
  </tr>
  <tr>
    <td><a href="ViewNotes.php">ViewNotes</a></td>
  </tr>
   <tr>
    <td><a href="ViewFaculty.php">ViewFaculty</a></td>
  </tr>
  <tr>
   <td><a href="ViewAnnouncement.php">ViewAnnoncement</a></td>
  </tr>
  <tr>
    <td><a href="PostComplaint.php">PostComplaint</a></td>
  </tr>
  <tr>
    <td><a href="MyProfile.php">MyProfile</a></td>
  </tr>
  <tr>
    <td><a href="Comment.php">Comment</a></td>
  </tr>
  <tr>
    <td><a href="AddPost.php">AddPost</a></td>
  </tr>
  <tr>
    <td><a href="Feedback.php">Feedback</a></td>
  </tr>
</table>
</body>
</html>