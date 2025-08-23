<?php
include("../Connection/Connection.php");
?><option> select subject</option>
<?php
$sel="select * from tbl_subject where course_id='".$_GET['did']."'";
$res=$Con->query($sel);
while($data=$res->fetch_assoc())
{
	?>
    
    <option value="<?php echo $data['subject_id']?>"> <?php  echo $data['subject_name'];?> </option>
    <?php
}
?>
