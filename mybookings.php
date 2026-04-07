<?php
session_start();
include "db.php";

if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

$result = $conn->prepare("
    SELECT service, name, address, date, time 
    FROM bookings 
    WHERE email = ? 
    ORDER BY STR_TO_DATE(CONCAT(date, ' ', time), '%Y-%m-%d %H:%i:%s') DESC
");

$result->bind_param("s", $email);
$result->execute();
$data = $result->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Bookings</title>
    <link rel="stylesheet" href="css/style.css">
    
    <style>

    .page-title h2{
    font-size:50px;
    color:#1e88e5;
    }
        
        .table-container{
            max-width:1500px;
            margin:40px auto;
            background:#fff;
            padding:50px;
            border-radius:10px;
            box-shadow:0 30px 25px rgba(46, 64, 136, 0.2);
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th, td{
            padding:30px;
            text-align:center;
            border-bottom:1px solid #ddd;
            font-size:28px;
        }

        th{
            background:#1e88e5;
            color:#fff;
        }

        tr:hover{
            background:#f1f1f1;
        }

        .back-btn{
            display:inline-block;
            margin-bottom:20px;
            padding:8px 25px;
            background:#1e88e5;
            color:#fff;
            text-decoration:none;
            border-radius:12px;
            font-size:25px
        }
        
    </style>
</head>
<body>

<div class="table-container">

    <a href="home.php" class="back-btn">← Back</a>

    
    <!-- TITLE -->
<div class="page-title">
    <h2>My Bookings</h2>
</div>

    <table>
<tr>
    <th>No.</th>
    <th>Service</th>
    <th>Name</th>
    <th>Address</th>
    <th>Date</th>
    <th>Time</th>
</tr>


        <?php if($data->num_rows > 0){ ?>
            <?php 
$no = 1;
while($row = $data->fetch_assoc()){ 
?>

                <tr>
                    <td><?=$no++ ?></td>
                    <td><?= $row['service']; ?></td>
                    <td><?= $row['name']; ?></td>
                    <td><?= $row['address']; ?></td>
                    <td><?= $row['date']; ?></td>
                    <td><?= date("h:i A", strtotime($row['time'])); ?></td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="5">No bookings found.</td>
            </tr>
        <?php } ?>

    </table>
</div>

</body>
</html>
