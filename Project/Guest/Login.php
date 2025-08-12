<?php

include ("../Assets/Connection/Connection.php");

session_start();

if (isset($_POST['btn_submit']))

{

  $email=$_POST['txt_email'];

  $password=$_POST['txt_password'];

  $seluser="select * from tbl_student where student_email='".$email."' and student_password='".$password."'";

  $userres=$Con->query($seluser);

  $selres="select * from tbl_faculty where faculty_email='".$email."' and faculty_password='".$password."'";

  $res=$Con->query($selres);

 

  $seladminreg="select * from tbl_adminreg where admin_email='".$email."' and admin_password='".$password."'";

  $adminregres=$Con->query($seladminreg);

  if($data=$userres->fetch_assoc())

  {

    $_SESSION['uid']=$data['student_id'];

    $_SESSION['uname']=$data['student_name'];

    header("location:../User/HomePage.php");

    }

else if($data=$res->fetch_assoc())

  {

    $_SESSION['fid']=$data['faculty_id'];

    $_SESSION['fname']=$data['faculty_name'];

    header("location:../Faculty/Homepage.php");

  }

else if($data=$adminregres->fetch_assoc())

{

  $_SESSION['aid']=$data['admin_id'];

  $_SESSION['aname']=$data['admin_name'];

  header("location:../User/HomePage.php");

   

  }

  else

  {

  ?>

<script>

alert("Not Found")

 window.location="Login.php"

</script>

<?php

}

}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Login</title>
</head>
<body>
<form id="form1" name="form1" method="post" action="">
    <table width="200" border="1">
        <tr>
            <td>Email</td>
            <td>
                <input type="text" name="txt_email" id="txt_email" required />
            </td>
        </tr>
        <tr>
            <td>Password</td>
            <td>
                <input type="password" name="txt_password" id="txt_password" required />
            </td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="btn_submit" id="btn_submit" value="Login" />
            </td>
        </tr>
    </table>
</form>
</body>
</html>
