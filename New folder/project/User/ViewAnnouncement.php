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
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>SINO</td>
      <td>Title</td>
      <td>Content </td>
      <td>Poster</td>
      <td>Date</td>
    </tr>
  <tr>
     <?php
	$i=0;
	$sel="select * from tbl_announcement";
	
	$row=$Con->query($sel);
	while($data=$row->fetch_assoc())
	{
		$i++; 
	
	?>
    <tr>
      <td><?php echo $i; ?> </td>
	  <td> <?php echo $data['announcement_title'];?></td>
      <td><?php echo $data['announcement_content']; ?> </td>
      <td><?php echo $data['announcement_poster']; ?> </td>
      <td><?php echo $data['announcement_date']; ?></td>
    </tr>
    <?php
	}
	?>
  </table>
</form>
</body>
</html>