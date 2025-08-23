<?php
if (isset ($_POST['btn_submit']))
{
  $fname=$_POST['txt_fname'];
  $lname=$_POST['txt_lname'];
  $gender=$_POST['gender'];
  $mark1=$_POST['txt_mark1'];
  $mark2=$_POST['txt_mark2'];
  $mark3=$_POST['txt_mark3'];
 $total=$mark1 + $mark2 + $mark3;
 if ($total >= 270)
 {
	 $grade='A+';
 }
 else if ($total >= 240)
 {
	 $grade = 'A';
 }
 else if ($total >= 210)
 {
	 $grade = 'B+';
 }else if ($total >= 180)
 {
	 $grade = 'B';
 }else if ($total >= 150)
 {
	 $grade = 'C';
 }
 else {
	 $grade = 'fail';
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
      <td>first name</td>
      <td><label for="txt_fname"></label>
      <input type="text" name="txt_fname" id="txt_fname" /></td>
    </tr>
    <tr>
      <td>last name</td>
      <td><label for="txt_lname"></label>
      <input type="text" name="txt_lname" id="txt_lname" /></td>
    </tr>
    <tr>
      <td>gender</td>
      <td><input type="radio" name="gender" id="txt_gender" value="male" />
        male
          <label for="txt_male">
            <input type="radio" name="gender" id="txt_gender" value="female" />
          female</label></td>
    </tr>
    <tr>
      <td>mark 1</td>
      <td><label for="txt_mark1"></label>
      <input type="text" name="txt_mark1" id="txt_mark1" /></td>
    </tr>
    <tr>
      <td>mark 2</td>
      <td><label for="txt_mark2"></label>
      <input type="text" name="txt_mark2" id="txt_mark2" /></td>
    </tr>
    <tr>
      <td>mark 3</td>
      <td><label for="txt_mark3"></label>
      <input type="text" name="txt_mark3" id="txt_mark3" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
  <p>&nbsp;</p>
</form>
</body>
</html>