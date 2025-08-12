<?php
include ("../Assets/Connection/Connection.php");
$subcatname="";
$subcatid="";
$catid="";
if (isset($_POST['btn_save']))
 {

	  $category=$_POST['sel_category'];
	 $subcategory=$_POST['txt_subcategory'];
	 $hid=$_POST['txt_hidden'];
	 if($hid=="")
	 {
		 
	 $insQry ="insert into tbl_subcategory(category_id,subcategory_name) value('".$category."','".$subcategory."')";
		 if ($Con-> query($insQry))
		 { 
			?>
			<script>
			alert("Inserted Successfully")
			window.location="SubCategory.php";
			</script>
			<?php
		 }
 }
 else
 {
	 $updqry="update tbl_subcategory set subcategory_name='".$subcategory."',category_id='".$category."' where subcategory_id='".$hid."'";
if($Con->query($updqry))
		 {
			 ?>
             <script>
			 alert("Updated Successfully")
			window.location="SuCategory.php"
			 </script>
             <?php
		 }
	 }
 }
	 
 if(isset($_GET['did']))
 {
	 $del="delete from tbl_subcategory where subcategory_id='".$_GET['did']."'";
	 if ($con->query($del))
	 {
 ?>
 <script>
 alert("Deleted")
 window.location="SubCategory.php";
 </script>
 <?php
	 }
 }
  $category_id="";
$subcategory_name="";
 if(isset($_GET['eid']))
{
	$selq="select * from tbl_subcategory where subcategory_id='".$_GET['eid']."'";
	$res=$Con->query($selq);
	$data=$res->fetch_assoc();
	$cateid=$data['category_id'];
	$subname=$data['subcategory_name'];
	$subcatid=$data['subcategory_id'];
		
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
      <td>Category</td>
      <td><label for="sel_category"></label>
        <select name="sel_category" id="sel_category">
          <option>---select---</option>
          <?php
		  $sel="select * from tbl_category";
		  $row=$Con->query($sel);
		  while($data=$row->fetch_assoc())
{
	?>
    <option <?php if($cat_id=$data['category_id'])
	{
	
		echo "selected";
	}
	?>
    value="<?php echo $data['category_id'];?>">
    
	       <?php echo $data['category_name'];?> </option>
           <?php
}
?>

      </select></td>
    </tr>
   
 <tr>
      <td>SubCategory</td>
      <td><label for="txt_subcategory"></label>
      <input type="text" name="txt_hidden" value="<?php echo $subcatid?>" />
      <label for="txt_id"</label>   
       <input type="text" name="txt_subcategory" value="<?php echo $subname?>" />  </td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_save" id="btn_save" value="Save" />
      <input type="submit" name="btn_cancel" id="btn_cancel" value="Cancel" /></td>
    </tr>
  </table>
  <table width="200" border="1">
    <tr>
      <td>SINO</td>
      <td>Category</td>
      <td>SubCategory</td>
      <td>Action</td>
    <tr>
       <?php
	$i=0;
	$sel="select * from tbl_subcategory s inner join tbl_category c on s.category_id=c.category_id";
	$row=$Con->query($sel);
	while($data=$row->fetch_assoc())
	{
		$i++; 
	?>
    <tr>
      <td><?php echo $i; ?> </td>
      <td><?php echo $data['category_name']; ?> </td>
      <td><?php echo $data['subcategory_name']; ?></td>
      <td><a href="SubCategory.php?did=<?php echo $data['subcategory_id'];?>">Delete</a> 
          <a href="SubCategory.php?eid=<?php echo $data['subcategory_id'];?>">Edit</a></td>	  
	  </tr>
	  <?php
	}
	?>
    </tr>
  </table>
</form>
</body>
</html>