<?php
include("../Assets/Connection/Connection.php");
$password="";
if(isset($_POST["btn_submit"]))
{
	$email=$_POST['txt_email'];
	$security=$_POST['sel_question'];
    $answer=$_POST['txt_answer'];
 $selQry="select * from tbl_student where student_email='".$email."' and student_securityquestion='".$security."' and student_answer='".$answer."'";

$row=$Con->query($selQry);
$data=$row->fetch_assoc();
$password=$data['student_password'];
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
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="text" name="txt_email" id="txt_email" /></td>
    </tr>
   <tr>
      <td>Security Question</td>
      <td><label for="sel_question"></label>
        <select name="sel_question" id="sel_question">
        <option >----select---</option>
         <option value="what is your favourite food?">what is your favourite food?</option>
        <option value="who is your role model?">who is your role model?</option>
        <option  value="what is your ambition?">what is your ambition?</option>
          <option value="what is your lucky number?">what is your lucky number?</option>
      </select></td>
    </tr>

   
    <tr>
      <td>Answer</td>
      <td><label for="txt_answer"></label>
      <input type="text" name="txt_answer" id="txt_answer" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><?php echo $password?></td>
   
    </tr>
  </table>
</form>
</body>
</html>