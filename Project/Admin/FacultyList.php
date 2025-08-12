<?php
include("../Assets/Connection/Connection.php");

if (isset($_GET['aid'])) {
    $upd = "UPDATE tbl_faculty SET faculty_status = 1 WHERE faculty_id = '" . $_GET['aid'] . "'";
    if($Con->query($upd))
    {
        ?>
        <script>
            alert("Accepted Successfully");
            window.location = "FacultyList.php";
        </script>
        <?php
    }
    
} 

if (isset($_GET['rid'])) {
    $upd = "UPDATE tbl_faculty SET faculty_status = 2 WHERE faculty_id = '" . $_GET['rid'] . "'";
    if($Con->query($upd))
    {
        ?>
        <script>
            alert("Rejected Successfully");
            window.location = "FacultyList.php";
        </script>
        <?php
    }
    
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Faculty Management</title>
</head>

<body>

    <h2>New Faculty</h2>
    <table cellpadding="10" border="1">
        <thead>
            <tr>
                <th>SLNO</th>
                <th>Name</th>
                <th>Email</th>
                <th>Address</th>
                <th>Department</th>
                <th>Contact</th>
                <th>Proof</th>
                <th>Photo</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 0;
            $sel = "SELECT * FROM tbl_faculty f inner join tbl_department d on f.department_id = d.department_id   WHERE faculty_status = 0";
            $row = $Con->query($sel);
            if ($row->num_rows > 0) {
                while ($data = $row->fetch_assoc()) {
                    ?>
                    <tr>
                        <td><?php echo ++$i ?></td>
                        <td><?php echo $data['faculty_name']; ?></td>
                        <td><?php echo $data['faculty_email']; ?></td>
                        <td><?php echo $data['faculty_address']; ?></td>
                        <td><?php echo $data['department_name']; ?></td>
                        <td><?php echo $data['faculty_contact']; ?></td>
                        <td><img width="150" src="../Assets/Files/FacultyPhotos/FacultyProof/<?php echo $data['faculty_proof']; ?>" alt="Faculty Proof" /></td>
                        <td><img width="150" src="../Assets/Files/FacultyPhotos/FacultyPhoto/<?php echo $data['faculty_photo']; ?>" alt="Faculty Photo" /></td>
                        <td>
                            <a href="FacultyList.php?aid=<?php echo $data['faculty_id']; ?>">Accept</a> |
                            <a href="FacultyList.php?rid=<?php echo $data['faculty_id']; ?>">Reject</a>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                ?>
                <tr>
                    <td colspan="9">No new faculty found.</td>
                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>

    <hr/>

    <h2>Verified Faculty</h2>
    <table cellpadding="10" border="1">
        <thead>
            <tr>
                <th>SLNO</th>
                <th>Name</th>
                <th>Email</th>
                <th>Address</th>
                <th>Department</th>
                <th>Contact</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 0;
            $sel = "SELECT * FROM tbl_faculty f inner join tbl_department d on f.department_id = d.department_id  WHERE faculty_status = 1";
            $row = $Con->query($sel);
            if ($row->num_rows > 0) {
                while ($data = $row->fetch_assoc()) {
                    ?>
                    <tr>
                        <td><?php echo ++$i ?></td>
                        <td><?php echo $data['faculty_name']; ?></td>
                        <td><?php echo $data['faculty_email']; ?></td>
                        <td><?php echo $data['faculty_address']; ?></td>
                        <td><?php echo $data['department_name']; ?></td>
                        <td><?php echo $data['faculty_contact']; ?></td>
                    </tr>
                    <?php
                }
            } else {
                ?>
                <tr>
                    <td colspan="6">No verified faculty found.</td>
                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>
    
    <hr/>

    <h2>Rejected Faculty</h2>
    <table cellpadding="10" border="1">
        <thead>
            <tr>
                <th>SLNO</th>
                <th>Name</th>
                <th>Email</th>
                <th>Address</th>
                <th>Department</th>
                <th>Contact</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 0;
            $sel = "SELECT * FROM tbl_faculty f inner join tbl_department d on f.department_id = d.department_id WHERE faculty_status = 2";
            $row = $Con->query($sel);
            if ($row->num_rows > 0) {
                while ($data = $row->fetch_assoc()) {
                    ?>
                    <tr>
                        <td><?php echo ++$i ?></td>
                        <td><?php echo $data['faculty_name']; ?></td>
                        <td><?php echo $data['faculty_email']; ?></td>
                        <td><?php echo $data['faculty_address']; ?></td>
                        <td><?php echo $data['department_name']; ?></td>
                        <td><?php echo $data['faculty_contact']; ?></td>
                    </tr>
                    <?php
                }
            } else {
                ?>
                <tr>
                    <td colspan="6">No rejected faculty found.</td>
                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>

</body>
</html>