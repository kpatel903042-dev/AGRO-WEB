<?php
if(session_status() == PHP_SESSION_NONE)
{
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Agro Web</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

<style>

.navbar{
    background:#1B5E20;
}

.navbar-brand{
    font-weight:bold;
}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">

<div class="container">

<a class="navbar-brand"
href="dashboard.php">

🌱 Agro Web

</a>

<button
class="navbar-toggler"
data-bs-toggle="collapse"
data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse"
id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link"
href="dashboard.php">
Dashboard
</a>
</li>

<li class="nav-item">
<a class="nav-link"
href="schemes.php">
Schemes
</a>
</li>

<li class="nav-item">
<a class="nav-link"
href="products.php">
Marketplace
</a>
</li>

<li class="nav-item">
<a class="nav-link"
href="assistant.php">
Assistant
</a>
</li>

<li class="nav-item">
<a class="nav-link"
href="orders.php">
Orders
</a>
</li>

<li class="nav-item">
<a class="nav-link"
href="profile.php">
Profile
</a>
</li>

<li class="nav-item">

<a
class="btn btn-danger ms-2"
href="logout.php">

Logout

</a>

</li>

</ul>

</div>

</div>

</nav>

<div class="container mt-4">