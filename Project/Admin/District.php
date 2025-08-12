<?php
include ("../Assets/Connection/Connection.php");
$district="";
$id="";
if (isset($_POST['btn_submit']))
 {
	 $district=$_POST['txt_district'];
	 $id=$_POST['txt_id'];
	 
	 if($id=="")
	 {
		 $insQry ="insert into tbl_district(district_name) value('".$district."')";
		 if ($Con-> query($insQry))
		 { 
			?>
			<script>
			alert("Inserted Successfully")
			window.location="District.php";
			</script>
			<?php
		 }
	 }
	 else
	 {
		 $upqry="update tbl_district set district_name='".$district."' where district_id='".$id."'";
		 if ($Con-> query($upqry))
		 { 
			?>
			<script>
			alert("Updated Successfully")
			window.location="District.php";
			</script>
			<?php
		 }
	 }
}
	 
if(isset($_GET['did']))
{
	$del="delete from tbl_district where district_id='".$_GET['did']."'";
	if ($Con-> query($del))
	 { 
	 
		?>
		<script>
		alert("Deleted")
		window.location="District.php";
		</script>
		<?php
	 }
	
}
$disname="";
$disid="";
if(isset($_GET['eid']))
{
	$selq="select * from tbl_district where district_id='".$_GET['eid']."'";
	$res=$Con->query($selq);
	$data=$res->fetch_assoc();
	
	$disname=$data['district_name'];
	$disid=$data['district_id'];
	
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
  <table width="200" border="1" align="center">
    <tr>
      <td>District</td>
      <td><label for="txt_district"></label>
      <input name="txt_id" type="hidden" value="<?php echo $disid; ?>"/>
      <input type="text" name="txt_district" id="txt_district" value="<?php echo $disname; ?>"/></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
  <br />
  <table width="200" border="1" align="center">
    <tr>
      <td>SI</td>
      <td>District</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
	$sel="select * from tbl_district";
	$row=$Con->query($sel);
	while($data=$row->fetch_assoc())
	{
		$i++;
		?>
    <tr>
      <td>
      <?php
      echo $i;
	  ?>
      </td>
      <td>
     <?php
      echo $data['district_name'];
	  ?>
      </td>
      <td><a href="District.php?did=<?php echo $data['district_id']; ?>">Delete</a>
      	  <a href="District.php?eid=<?php echo $data['district_id']; ?>">Edit</a></td>
    </tr>
    <?php
	}
	?>
  </table>
</form>
</body>
</html>