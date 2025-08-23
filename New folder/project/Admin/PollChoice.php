<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_submit']))
 {
	 $choice=$_POST['txt_choice'];
	 {
	  $insQry ="insert into tbl_pollchoice(pollchoice_value,pollhead_id) values('".$choice."','".$_GET['hid']."')";
		 if ($Con-> query($insQry))
		 { 
			?>
			<script>
			alert("Inserted Successfully")
			window.location="PollChoice.php?hid=<?php echo $_GET['hid']?>";
			</script>
			<?php
		 }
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
      <td>Choice</td>
      <td><label for="txt_details"></label>
      <input type="text" name="txt_choice" id="txt_choice"/></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      <td>SINO</td>
      <td>Choice</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
	$sel="select * from tbl_pollchoice";
	$row=$Con->query($sel);
	while($data=$row->fetch_assoc())
	{
		$i++;
		?>
    <tr>
      <td><?php echo $i;?></td>
      <td><?php echo $data['pollchoice_value'];?></td>
      <td><a href="#">Delete</a></td>
    </tr>
    <?php
	}
	?>
  </table>
  <p>&nbsp;</p>
</form>
</body>
</html>