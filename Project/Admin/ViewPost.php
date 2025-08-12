<?php
include("../Assets/Connection/Connection.php");
session_start();

$sel = "SELECT p.*, s.student_name FROM tbl_post p INNER JOIN tbl_student s ON p.student_id = s.student_id";
$result = $Con->query($sel);

$i = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>View Student Posts</title>
</head>
<body>

<h2 align="center">View Student Posts</h2>

<table align="center" border="1" >
<thead>
<tr>
<th>SINO</th>
<th>Student Name</th>
<th>Description</th>
<th>File</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php
while ($row = $result->fetch_assoc()) {
$i++;
$fileExtension = pathinfo($row['post_file'], PATHINFO_EXTENSION);
$isImage = in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif']);
$isVideo = in_array($fileExtension, ['mp4', 'webm', 'ogg']);
?>
<tr>
<td><?php echo $i; ?></td>
<td><?php echo $row['student_name']; ?></td>
<td><?php echo $row['post_description']; ?></td>
<td>
<?php if ($isImage) { ?>
<img src="../Assets/Files/Student/<?php echo $row['post_file']; ?>" width="150" height="150" alt="Post Image" />
<?php } elseif ($isVideo) { ?>
<video width="150" height="150" controls>
<source src="../Assets/Files/Student/<?php echo $row['post_file']; ?>" type="video/<?php echo $fileExtension; ?>">
Your browser does not support the video tag.
</video>
<?php } else { ?>
<a href="../Assets/Files/Student/<?php echo $row['post_file']; ?>" target="_blank">View File</a>
<?php } ?>
</td>
<td><a href="AddPost.php?pid=<?php echo $row['post_id']?>">Comment</a></td>
</tr>
<?php
}
?>
</tbody>
</table>

</body>
</html>