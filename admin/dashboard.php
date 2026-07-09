<?php
session_start();
include("../includes/db.php");

$total_farmers = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users"));
$total_products = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM products"));
$total_orders = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM orders"));
$total_schemes = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM schemes"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2 class="mb-4">Admin Dashboard</h2>

<div class="row">

<div class="col-md-3">
<div class="card bg-success text-white">
<div class="card-body">
<h5>Farmers</h5>
<h2><?php echo $total_farmers; ?></h2>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card bg-primary text-white">
<div class="card-body">
<h5>Products</h5>
<h2><?php echo $total_products; ?></h2>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card bg-warning text-white">
<div class="card-body">
<h5>Orders</h5>
<h2><?php echo $total_orders; ?></h2>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card bg-danger text-white">
<div class="card-body">
<h5>Schemes</h5>
<h2><?php echo $total_schemes; ?></h2>
</div>
</div>
</div>

</div>

</div>

</body>
</html>