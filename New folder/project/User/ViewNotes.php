<?php
include ("../Assets/Connection/Connection.php");
?>
 <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<h1 align="center">  VIEW NOTES </h1>
  <table width="200" border="1">
    <tr>
      <td>SINO</td>
       <td>Faculty</td>
      <td>Department</td>
      <td>Course</td>
      <td>Subject</td>
      <td>Title</td>
      <td>File</td>
    </tr>
    <tr>
     <?php
	$i=0;
	$sel="select * from tbl_note n inner join tbl_faculty f on n.faculty_id=f.faculty_id inner join tbl_department d on f.department_id=d.department_id inner join tbl_subject s on n.subject_id=s.subject_id inner join tbl_course c on s.course_id=c.course_id";
	
	$row=$Con->query($sel);
	while($data=$row->fetch_assoc())
	{
		$i++; 
	
	?>
    <tr>
      <td><?php echo $i; ?> </td>
	  <td> <?php echo $data['faculty_name'];?></td>
      <td><?php echo $data['department_name']; ?> </td>
      <td><?php echo $data['course_name']; ?> </td>
      <td><?php echo $data['subject_name']; ?></td>
      <td><?php echo $data['note_title']; ?></td>
        <td>
    <a href="Note.php?nid=<?php echo $data['note_id']; ?>">View File</a>
    </td>
    <?php
	}
	?>
  </table>
</form>
</body>
