<?php
include ("../Assets/Connection/Connection.php");
if (isset($_POST['btn_submit']))
 {
	   $details=$_POST['txt_details'];
	   
 $insQry="insert into tbl_pollhead(pollhead_details)values('".$details."')";
if ($Con-> query($insQry))
		 { 
			?>
			<script>
			alert("Inserted Successfully")
			window.location="PollHead.php";
			</script>
			<?php
		 }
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
      <td>Details</td>
      <td><label for="txt_details"></label>
      <textarea name="txt_details" id="txt_details" cols="45" rows="5"></textarea></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
  <table width="200" border="1">
    <tr>
      <td>SINO</td>
      <td>Details</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
	$sel="select * from tbl_PollHead";
	$row=$Con->query($sel);
	while($data=$row->fetch_assoc())
	{
		$i++;
		?>
    <tr>
      <td><?php echo $i;?> </td>
      <td><?php echo $data['pollhead_details'];?></td>
      <td><a href="PollChoice.php?hid=<?php echo $data['pollhead_id']; ?>">Add Choice</a>
    </tr>
    <?php
	}
	?>
  </table>
</form>
</body>
</html>