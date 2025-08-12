<?php
include ("../Assets/Connection/Connection.php");
$category="";
$id="";
 if (isset($_POST['btn_submit']))
 {
	 $category=$_POST['txt_category'];
	 $id=$_POST['txt_id'];
	 
	 if($id=="")
	 {
	 $insQry ="insert into tbl_category(category_name) values('".$category."')";
	 if ($Con-> query($insQry))
	 {
		 ?>
		<script>
        alert("Inserted Successfully")
        window.location="Category.php"
        </script>
         <?php
	 }
	 
	 }
	 else
	 {
		 $upqry="update tbl_category set category_name='".$category."' where category_id='".$id."'";
		 if ($Con-> query($upqry))
		 { 
			?>
			<script>
			alert("Updated Successfully")
			window.location="Category.php";
			</script>
			<?php
		 }
	 }

 }
	 
if(isset($_GET['did']))
{
	$del="delete from tbl_category where category_id='".$_GET['did']."'";
	if ($Con-> query($del))
	 { 
	 
		?>
		<script>
		alert("Deleted")
		window.location="Category.php";
		</script>
		<?php
	 }
	
}
$categoryname="";
$categoryid="";
if(isset($_GET['eid']))
{
	$selq="select * from tbl_category where category_id='".$_GET['eid']."'";
	$res=$Con->query($selq);
	$data=$res->fetch_assoc();
	
	$categoryname=$data['category_name'];
    $categoryid=$data['category_id'];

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
      <td><label for="txt_category"></label>
      <input name="text" type="hidden" value="<?php echo $categoryid;?>"/> 
      <input type="text" name="txt_category" id="txt_category" value="<?php echo $categoryname;?>"/>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
  <table width="200" border="1">
    <tr>
      <td>SlNO</td>
      <td>Category</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
	$sel="select * from tbl_category";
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
      echo $data['category_name'];
	  ?>
      </td>
      <td><a href="Category.php?did=<?php echo $data['category_id']; ?>">Delete</a>
      <a href="Category.php?eid=<?php echo $data['category_id']; ?>">Edit</a></td>
    </tr>
    <?php
	}
	?>
  </table>
</form>
</body>
</html>