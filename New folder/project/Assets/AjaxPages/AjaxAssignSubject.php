<?php
include("../Connection/Connection.php");
session_start();
?><option> select subject</option>
<?php
$sel="select * from tbl_assignsubject s inner join tbl_subject sb on s.subject_id=sb.subject_id where sb.semester_id='".$_GET['sid']."' and s.course_id ='".$_GET['cid']."' and faculty_id='".$_SESSION['fid']."'";
$res=$Con->query($sel);
while($data=$res->fetch_assoc())
{
	?>
    
    <option value="<?php echo $data['subject_id']?>"> <?php  echo $data['subject_name'];?> </option>
    <?php
}
?>
