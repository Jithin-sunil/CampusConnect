<?php
include ("../Assets/Connection/Connection.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Faculty List</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
    <table width="100%" border="1">
        <thead>
            <tr>
                <th>SINO</th>
                <th>Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Photo</th>
                <th>Department</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $i=0;
            $sel="SELECT * FROM tbl_faculty f INNER JOIN tbl_department d ON f.department_id = d.department_id where faculty_status = 1";
            $res=$Con->query($sel);
            while($data=$res->fetch_assoc())
            {
                $i++;
            ?>
            <tr>
                <td><?php echo $i;?></td>
                <td><?php echo $data['faculty_name']; ?></td>
                <td><?php echo $data['faculty_email']; ?></td>
                <td><?php echo $data['faculty_contact']; ?></td>
                <td><img src="../Assets/Files/FacultyPhotos/FacultyPhoto/<?php echo $data['faculty_photo']; ?>" width="100" height="100" alt="Faculty Photo"/></td>
                <td><?php echo $data['department_name']; ?></td>
                <td><a href="AssignSubject.php?fid=<?php echo $data['faculty_id']?>">Assign</a></td>
            </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</form>
</body>
</html>