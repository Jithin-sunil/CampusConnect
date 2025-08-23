<?php
include ("../Assets/Connection/Connection.php");
$plcname="";
$plcid="";
$disid="";
if (isset($_POST['btn_save']))
 {
	   $district=$_POST['sel_dis'];
	 $place=$_POST['txt_place'];
	 $hid=$_POST['txt_hidden'];
	 if($hid=="")
	 {
	  echo $insQry ="insert into tbl_place(district_id,place_name) values('".$district."','".$place."')";
		 if ($Con-> query($insQry))
		 { 
			?>
			<script>
			//alert("Inserted Successfully")
			//window.location="Place.php";
			</script>
			<?php
		 }
	 }
	 else
	 {
		 $updqry="update tbl_place set place_name='".$place."',district_id='".$district."'where place_id='".$hid."'";
		 if($Con->query($updqry))
		 {
			 ?>
             <script>
			 //alert("Updated Successfully")
			// window.location="Place.php"
			 </script>
             <?php
		 }
	 }
 }
	 if(isset($_GET['did']))
 {
	 $del="delete from tbl_place where place_id='".$_GET['did']."'";
	 if ($Con->query($del))
	 {
 ?>
 <script>
 alert("Deleted")
 window.location="Place.php";
 </script>
 <?php
	 }
 }
if(isset($_GET['eid']))
{
	$selq="select * from tbl_place where place_id='".$_GET['eid']."'";
	$res=$Con->query($selq);
	$data=$res->fetch_assoc();
	$dis_id=$data['district_id'];
	$plcname=$data['place_name'];
	$plcid=$data['place_id'];
	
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
      <td>District</td>
      <td><label for="sel_dis"></label>
        <select name="sel_dis" id="sel_dis">
          <option>--Select--</option>
          <?php
		  $sel="select * from tbl_district";
		  $row=$Con->query($sel);
		  while($data=$row->fetch_assoc())
{
	?>
    <option <?php if($dis_id=$data['district_id'])
	{
	
		echo "selected";
	}
	?>
    value="<?php echo $data['district_id'];?>">
    
	       <?php echo $data['district_name'];?> </option>
           <?php
}
?>
      </select></td>
    </tr>
    <tr>
      <td>Place</td>
      <td><label for="txt_place"></label>
      <input type="text" name="txt_hidden" value="<?php echo $plcid?>" />
      <label for="txt_id"></label>
      <input type="text" name="txt_place" value="<?php echo $plcname?> " /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_save" id="btn_save" value="Save" />
      <input type="submit" name="btn_cancel" id="btn_cancel" value="Cancel" /></td>
    </tr>
  </table>
  <table width="200" border="1">
    <tr>
      <td>SINO</td>
      <td>District</td>
      <td>Place</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
	$sel="select * from tbl_place p inner join tbl_district d on p.district_id=d.district_id";
	$row=$Con->query($sel);
	while($data=$row->fetch_assoc())
	{
		$i++; 
	?>
    <tr>
      <td><?php echo $i; ?> </td>
      <td><?php echo $data['district_name']; ?> </td>
      <td><?php echo $data['place_name']; ?></td>
      <td><a href="Place.php?did=<?php echo $data['place_id'];?>">Delete</a>
       <a href="Place.php?eid=<?php echo $data['place_id'];?>">Edit</a></td>	   
	  
	  </tr>
	  <?php
	}
	?>
    </tr>
  </table><a href="Place.php">Place</a>
</form>
</body>
</html>