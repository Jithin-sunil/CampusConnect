<?php
include ("../Assets/Connection/Connection.php");
$department="";
$id="";
if (isset($_POST['btn_submit']))
{
    $department=$_POST['txt_department'];
    $id=$_POST['txt_id'];
    
    if($id=="")
    {
        $insQry ="insert into tbl_department(department_name) value('".$department."')";
        if ($Con-> query($insQry))
        { 
            ?>
            <script>
            alert("Inserted Successfully");
            window.location="Department.php";
            </script>
            <?php
        }
    }
    else
    {
        $upqry="update tbl_department set department_name='".$department."' where department_id='".$id."'";
        if ($Con-> query($upqry))
        { 
            ?>
            <script>
            alert("Updated Successfully");
            window.location="Department.php";
            </script>
            <?php
        }
    }
}
    
if(isset($_GET['did']))
{
    $del="delete from tbl_department where department_id='".$_GET['did']."'";
    if ($Con-> query($del))
    { 
        ?>
        <script>
        alert("Deleted");
        window.location="Department.php";
        </script>
        <?php
    }
    
}

$depname="";
$depid="";
if(isset($_GET['eid']))
{
    $selq="select * from tbl_department where department_id='".$_GET['eid']."'";
    $res=$Con->query($selq);
    $data=$res->fetch_assoc();
    
    $depname=$data['department_name'];
    $depid=$data['department_id'];
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Department Management</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
    <table width="200" border="1">
        <tr>
            <td>Department</td>
            <td>
                <input name="txt_id" type="hidden" value="<?php echo $depid; ?>"/>
                <input type="text" name="txt_department" id="txt_department" value="<?php echo $depname; ?>"/>
            </td>
        </tr>
        <tr>
            <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
        </tr>
    </table>
    <table width="200" border="1">
        <thead>
            <tr>
                <th>SINO</th>
                <th>Department</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i=0;
            $sel="select * from tbl_department";
            $row=$Con->query($sel);
            while($data=$row->fetch_assoc())
            {
                $i++;
            ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $data['department_name']; ?></td>
                <td>
                    <a href="Department.php?did=<?php echo $data['department_id']; ?>">Delete</a>
                    <a href="Department.php?eid=<?php echo $data['department_id']; ?>">Edit</a>
                </td>
            </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</form>
</body>
</html>