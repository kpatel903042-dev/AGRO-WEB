<?php
session_start();

if(!isset($_SESSION['user_id']))
{
header("Location: login.php");
exit();
}

include("includes/header.php");
?>

<div class="container-fluid">

<div class="row">

<div class="col-md-3">

<div class="list-group shadow">

<a href="dashboard.php" class="list-group-item list-group-item-action active">
Dashboard
</a>

<a href="assistant.php" class="list-group-item list-group-item-action">
AI Assistant
</a>

<a href="schemes.php" class="list-group-item list-group-item-action">
Government Schemes
</a>

<a href="products.php" class="list-group-item list-group-item-action">
Marketplace
</a>

<a href="recommendation.php" class="list-group-item list-group-item-action">
Crop Recommendation
</a>

<a href="weather.php" class="list-group-item list-group-item-action">
Weather
</a>

<a href="market_price.php" class="list-group-item list-group-item-action">
Market Prices
</a>

<a href="orders.php" class="list-group-item list-group-item-action">
My Orders
</a>

<a href="profile.php" class="list-group-item list-group-item-action">
Profile
</a>

</div>

</div>

<div class="col-md-9">

<h2 class="mb-4">
Welcome Farmer 🌱
</h2>

<div class="row">

<div class="col-md-3">
<div class="card shadow text-center">
<div class="card-body">
<h5>Total Orders</h5>
<h2>12</h2>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card shadow text-center">
<div class="card-body">
<h5>Schemes</h5>
<h2>4</h2>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card shadow text-center">
<div class="card-body">
<h5>Products</h5>
<h2>20</h2>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card shadow text-center">
<div class="card-body">
<h5>Weather</h5>
<h2>28°C</h2>
</div>
</div>
</div>

</div>

<div class="card mt-4 shadow">

<div class="card-body">

<h4>Agro Web Services</h4>

<ul>
<li>AI Farmer Assistant</li>
<li>Government Schemes</li>
<li>Soil Testing</li>
<li>Crop Recommendation</li>
<li>Marketplace</li>
<li>Weather Forecast</li>
<li>Market Price Updates</li>
</ul>

</div>

</div>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>