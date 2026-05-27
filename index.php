<?php
$conn=mysqli_connect("localhost","root","","labella");
if(!$conn){
    die("Connection failed");
}
if($_SERVER['REQUEST_METHOD']=='POST' && $_POST['action']=='create'){
    $cname=htmlspecialchars(trim($_POST['customer_name']));
    $service=htmlspecialchars(trim($_POST['service_name']));
    $date=$_POST['appointment_date'];
    $mobile=htmlspecialchars(trim($_POST['mobile']));
    $beautician=htmlspecialchars(trim($_POST['beautician_name']));


    if($cname && $service&& $date && $mobile && $beautician){
        $sql="INSERT INTO bookings(customer_name,service_name,appointment_date,mobile,beautician_name) VALUES ('$cname','$service','$date','$mobile','$beautician')";
        mysqli_query($conn,$sql);
        $sucess="Booking added!";
    }else{$error="Please fill all the fields";}
}
if(isset($_GET['delete'])){
    $id=intval($_GET['delete']);
    mysqli_query($conn,"DELETE FROM bookings WHERE id=$id");
    header('Location:index.php');
    exit();
}
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'update'){
    $id = intval($_POST['id']);
    $cname = htmlspecialchars(trim($_POST['customer_name']));
    $service = htmlspecialchars(trim($_POST['service_name']));
    $date = $_POST['appointment_date'];
    $mobile = htmlspecialchars(trim($_POST['mobile']));
    $beautician = htmlspecialchars(trim($_POST['beautician_name']));

    $sql = "UPDATE bookings SET customer_name='$cname', service_name='$service', appointment_date='$date', mobile='$mobile', beautician_name='$beautician' WHERE id=$id";
    mysqli_query($conn, $sql);
    header('Location: index.php');
    exit();
}
$editRow=null;
if(isset($_GET['edit'])){
    $id=intval($_GET['edit']);
    $res=mysqli_query($conn,"SELECT * FROM bookings WHERE id=$id");
    $editRow=mysqli_fetch_assoc($res);
}
$result=mysqli_query($conn,"SELECT*FROM bookings");
?>
<!DOCTYPE html>
<html>
<head>
    <title>La Bella</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page-header">
        <img src="banner.png" alt="La Bella Banner">
        <div class="header-overlay">
        <h1>La Bella</h1>
        <p>Beauty Parlour Booking</p>
        </div>
        </div>
    <?php if($editRow):?>
        <h2>Edit Booking</h2>
        <!-- <form mrthod="POST" action="index.php"> -->
            <form method="post" action="index.php">
                <!-- <label>Customer Name</label> -->
            <input type="hidden" name="action" value="update">
            
            <input type="hidden" name="id" value="<?= $editRow['id'] ?>">
            <label>Customer Name</label>
            <input type="text" name="customer_name" value="<?= $editRow['customer_name'] ?>" required><br>
            <label>Service Name</label>
            <select name="service_name" required>
                <option value="<?= $editRow['service_name']?>"<?= $editRow['service_name'] ?></option>
                 <option value="<?= $editRow['service_name'] ?>"><?= $editRow['service_name'] ?></option>
                <option value="Facial">Facial</option>
                <option value="Waxing">Waxing</option>
                <option value="Threading">Threading</option>
                <option value="Haircut">Haircut</option>
                <option value="Manicure">Manicure</option>
                <option value="Pedicure">Pedicure</option>
                <option value="Bridal Makeup">Bridal Makeup</option>
                </select><br>
                <label>Appointment Date</label>
                <input type="date" name="appointment_date" value="<?= $editRow['appointment_date'] ?>" required><br>
                <label>Mobile Number</label>
                <input type="text" name="mobile" value="<?= $editRow['mobile'] ?>" required><br>
                <label> Beautician Name</label>
                <select name="beautician_name" required>
    <option value="">-- Select Beautician --</option>
    <option value="Priya">Priya</option>
    <option value="Anjali">Anjali</option>
    <option value="Neha">Neha</option>
    <option value="Sunita">Sunita</option>
    <option value="Meena">Meena</option>
</select>
                <button type="submit">Update Booking</button>
                </form>
                <?php endif; ?>
    <h2>Add Booking</h2>
    <?php if(isset($sucess)): ?>
        <p><?=$sucess?></p>
        <?php elseif(isset($error)):?>
            <p><?= $error ?></p>
            <?php endif;?>
    <form method="POST" action="index.php">
        <input type="hidden" name="action" value="create">
        <label>Customer Name</label>
        <input type="text" name="customer_name" required><br>
        <label>Service Name</label>
        <!-- <input type="text" name="service_name" required><br> -->
         <select name="service_name" required>
            <option value="">-- Select Services --</option>
            <option value="Facial">Facial</option>
            <option value="Waxing">Waxing</option>
            <option value="Threading">Threading</option>
            <option value="Haircut">Haircut</option>
            <option value="Manicure">Manicure</option>
            <option value="Pedicure">Pedicure</option>
            <option value="Bridal Makeup">Bridal Makeup</option>
            </select>
        <label>Appointment Date</label>
        <input type="date" name="appointment_date" required><br>
        <label>Mobile Number</label>
        <input type="text" name="mobile" maxlength="10" required><br>
        <label>Beautician Name</label>
        <!-- <input type="text" name="beautician_name" required><br> -->
         <select name="beautician_name" required>
        <option value="">-- Select Beautician --</option>
        <option value="Priya">Priya</option>
        <option value="Anjali">Anjali</option>
        <option value="Neha">Neha</option>
        <option value="Sunita">Sunita</option>
        <option value="Meena">Meena</option>
    </select>
        <button type="submit">Add Bookings</button>
        </form>
        <h2>All Bookings</h2>
        <div class="table-wrap">
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Service</th>
                <th>Date</th>
                <th>Mobile</th>
                <th>Beautician</th>
                <th>Actions</th>
                </tr>
                <?php while($row=mysqli_fetch_assoc($result)):?>
                    <tr>
                        <td><?=$row['id'] ?></td>
                        <td><?= $row['customer_name']?></td>
                        <td><?= $row['service_name']?></td>
                        <td><?=$row['appointment_date']?></td>
                        <td><?= $row['mobile']?></td>
                        <td> <?= $row['beautician_name']?></td>
                        <td>
                        <a href="index.php?edit=<?= $row['id'] ?>">Edit</a>
                        <a href="index.php?delete=<?=$row['id'] ?>">Delete</a>
                        </td>
                        </tr>
                        <?php endwhile; ?>
                        </table>
                        </div>
                        <footer> <p>&copy; 2026 La Bella. All rights reserved.</p> </footer>
</body>
</html>