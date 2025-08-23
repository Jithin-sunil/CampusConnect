<?php
include("../Assets/Connection/Connection.php");
session_start();

$sel = "select * from tbl_post p inner join tbl_student s on p.student_id = s.student_id";
$result = $Con->query($sel);

$i = 0;
?>

<!DOCTYPE html>
<html>
<head>
  <title>View Student Posts</title>
</head>
<body>

<h2 align="center"> View Student Posts</h2>

<table align="center" border="1" >
  <tr>
    <th>SINO</th>
    <th>Description</th>
    <th>File</th>
    <th>Action</th>
  </tr>

<?php
while ($row = $result->fetch_assoc()) {
  $i++;
  ?>
  <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $data['post_description']; ?></td>
      <td><?php echo $data['post_file']; ?></td>
     
      <td><a href="AddPost.php?pid=<?php echo $data['post_id']?>">Comment</a></td>
  </tr>
<?php
}
?>
</table>

</body>
</html>