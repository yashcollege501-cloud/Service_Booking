<?php
session_start();
include "db.php";

/* CHECK ADMIN LOGIN */

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

/* DELETE BOOKING */

if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM bookings WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
}

/* UPDATE STATUS */

if(isset($_GET['status']) && isset($_GET['id'])){
    $id = intval($_GET['id']);
    $status = $_GET['status'];

    $stmt = $conn->prepare("UPDATE bookings SET status=? WHERE id=?");
    $stmt->bind_param("si",$status,$id);
    $stmt->execute();
}

/* SEARCH */

$search = $_GET['search'] ?? "";
$serviceFilter = $_GET['service'] ?? "";
$sort = $_GET['sort'] ?? "";

$order = "ORDER BY id DESC";

if($sort == "service"){ $order = "ORDER BY service ASC"; }
if($sort == "date"){ $order = "ORDER BY date ASC"; }
if($sort == "time"){ $order = "ORDER BY time ASC"; }

/* WHERE */

$where = "WHERE 1";

if($search != ""){
$where .= " AND (email LIKE '%$search%' OR name LIKE '%$search%')";
}

if($serviceFilter != ""){
$where .= " AND service='$serviceFilter'";
}

/* BOOKINGS */

$bookings = $conn->query("
SELECT id,service,name,address,date,time,email,status
FROM bookings
$where
$order
");

/* USERS */

$users = $conn->query("SELECT id,email FROM users ORDER BY id DESC");

/* COUNTS */

$totalUsers = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];

$totalBookings = $conn->query("SELECT COUNT(*) as total FROM bookings")->fetch_assoc()['total'];

$pending = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='Pending'")->fetch_assoc()['total'];

$approved = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='Approved'")->fetch_assoc()['total'];

$completed = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='Completed'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<link rel="stylesheet" href="css/admin.css">

</head>

<body>

<header class="navbar">

<div class="logo">
Multi Service Booking - Admin Panel
</div>

<a class="logout" href="logout.php">Logout</a>

</header>

<main class="container">

<!-- STATS -->

<section class="stats">

<div class="card stat-card">
<h3>Total Users</h3>
<p class="big"><?php echo $totalUsers; ?></p>
</div>

<div class="card stat-card">
<h3>Total Bookings</h3>
<p class="big"><?php echo $totalBookings; ?></p>
</div>

<div class="card stat-card">
<h3>Pending</h3>
<p class="big"><?php echo $pending; ?></p>
</div>

<div class="card stat-card">
<h3>Approved</h3>
<p class="big"><?php echo $approved; ?></p>
</div>

<div class="card stat-card">
<h3>Completed</h3>
<p class="big"><?php echo $completed; ?></p>
</div>

</section>

<!-- BOOKINGS -->

<section class="card">

<h2 class="heading">Bookings</h2>

<form method="GET" class="filter-form">

<input type="text" name="search" placeholder="Search Email or Name">

<select name="service">
<option value="">All Services</option>
<option value="Electrician">Electrician</option>
<option value="Plumber">Plumber</option>
<option value="Mechanic">Mechanic</option>
<option value="Carpenter">Carpenter</option>
<option value="AC Repair">AC Repair</option>
</select>

<select name="sort">
<option value="">Sort By</option>
<option value="service">Service</option>
<option value="date">Date</option>
<option value="time">Time</option>
</select>

<button type="submit">Apply</button>

</form>

<table>

<thead>

<tr>
<th class="sub">ID</th>
<th class="sub">Email</th>
<th class="sub">Service</th>
<th class="sub">Name</th>
<th class="sub">Address</th>
<th class="sub">Date</th>
<th class="sub">Time</th>
<th class="sub">Status</th>
<th class="sub">Action</th>
</tr>

</thead>

<tbody>

<?php while($row = $bookings->fetch_assoc()){ ?>

<tr>

<td class="detail"><?php echo $row['id']; ?></td>
<td class="detail"><?php echo $row['email']; ?></td>
<td class="detail"><?php echo $row['service']; ?></td>
<td class="detail"><?php echo $row['name']; ?></td>
<td class="detail"><?php echo $row['address']; ?></td>
<td class="detail"><?php echo $row['date']; ?></td>
<td class="detail"><?php echo date("h:i A",strtotime($row['time'])); ?></td>

<td>

<?php
$status = strtolower($row['status']);
echo "<span class='status $status'>".$row['status']."</span>";
?>

</td>

<td class="actions">

<a class="approve" href="?status=Approved&id=<?php echo $row['id']; ?>">Approve</a>

<a class="complete" href="?status=Completed&id=<?php echo $row['id']; ?>">Complete</a>

<a class="cancel" href="?status=Cancelled&id=<?php echo $row['id']; ?>">Cancel</a>

<a class="delete" href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete booking?')">Delete</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</section>

<!-- USERS -->

<section class="card">

<h2 class="heading">Users</h2>

<table>

<thead>
<tr>
<th>ID</th>
<th>Email</th>
</tr>
</thead>

<tbody>

<?php while($u = $users->fetch_assoc()){ ?>

<tr>
<td class="center"><?php echo $u['id']; ?></td>
<td class="center"><?php echo $u['email']; ?></td>
</tr>

<?php } ?>

</tbody>

</table>

</section>

</main>

</body>
</html>