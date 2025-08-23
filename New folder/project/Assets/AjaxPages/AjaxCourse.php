<?php
include("../Connection/Connection.php");
?><option> select course</option>
<?php
$sel="select * from tbl_course where department_id='".$_GET['did']."'";
$res=$Con->query($sel);
while($data=$res->fetch_assoc())
{
	?>
    
    <option value="<?php echo $data['course_id']?>"> <?php  echo $data['course_name'];?> </option>
    <?php
}
?>
