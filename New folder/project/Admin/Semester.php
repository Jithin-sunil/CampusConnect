<?php
include ("../Assets/Connection/Connection.php");
$semester="";
$id="";
if (isset($_POST['btn_submit']))
 {
	 $semester=$_POST['txt_semester'];
	 $id=$_POST['txt_id'];
	 
	 if($id=="")
	 {
		 $insQry ="insert into tbl_semester(semester_name) value('".$semester."')";
		 if ($Con-> query($insQry))
		 { 
			?>
			<script>
			alert("Inserted Successfully")
			window.location="Semester.php";
			</script>
			<?php
		 }
	 }
	 else
	 {
		 $upqry="update tbl_semester set semester_name='".$semester."' where semester_id='".$id."'";
		 if ($Con-> query($upqry))
		 { 
			?>
			<script>
			alert("Updated Successfully")
			window.location="Semester.php";
			</script>
			<?php
		 }
	 }
}
	 
if(isset($_GET['did']))
{
	$del="delete from tbl_semester where semester_id='".$_GET['did']."'";
	if ($Con-> query($del))
	 { 
	 
		?>
		<script>
		alert("Deleted")
		window.location="Semester.php";
		</script>
		<?php
	 }
	
}
$semname="";
$semid="";
if(isset($_GET['eid']))
{
	$selq="select * from tbl_semester where semester_id='".$_GET['eid']."'";
	$res=$Con->query($selq);
	$data=$res->fetch_assoc();
	
	$semname=$data['semester_name'];
	$semid=$data['semester_id'];
	
}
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
      <td>Semester</td>
      <td><label for="txt_semester"></label>
       <input name="txt_id" type="hidden" value="<?php echo $semid; ?>"/>
      <input type="text" name="txt_semester" id="txt_semester" value="<?php echo $semname; ?>"/></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
  <table width="200" border="1">
    <tr>
      <td>SINO</td>
      <td>Semester</td>
      <td>Action</td>
    </tr>
   <?php
	$i=0;
	$sel="select * from tbl_semester";
	$row=$Con->query($sel);
	while($data=$row->fetch_assoc())
	{
		$i++;
		?>
    <tr>
      <td><?php echo $i;?></td>
      <td><?php echo $data['semester_name'];?></td>
      <td><a href="Semester.php?did=<?php echo $data['semester_id']; ?>">Delete</a><br />
      	  <a href="Semester.php?eid=<?php echo $data['semester_id']; ?>">Edit</a></td>
    </tr>
    <?php
	}
	?>
  </table>
</form>
</body>
</html>