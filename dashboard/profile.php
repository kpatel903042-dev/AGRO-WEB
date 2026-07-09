<?php

session_start();

include("includes/db.php");
include("includes/header.php");

$id=$_SESSION['user_id'];

$query=mysqli_query($conn,
"SELECT * FROM users WHERE id='$id'");

$user=mysqli_fetch_assoc($query);

?>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h3>My Profile</h3>

</div>

<div class="card-body">

<table class="table">

<tr>
<th>Full Name</th>
<td><?php echo $user['fullname']; ?></td>
</tr>

<tr>
<th>Email</th>
<td><?php echo $user['email']; ?></td>
</tr>

<tr>
<th>Mobile</th>
<td><?php echo $user['mobile']; ?></td>
</tr>

<tr>
<th>State</th>
<td><?php echo $user['state']; ?></td>
</tr>

<tr>
<th>District</th>
<td><?php echo $user['district']; ?></td>
</tr>

<tr>
<th>Village</th>
<td><?php echo $user['village']; ?></td>
</tr>

<tr>
<th>Farm Size</th>
<td><?php echo $user['farm_size']; ?></td>
</tr>

</table>

<a href="#" class="btn btn-success">
Edit Profile
</a>

<a href="#" class="btn btn-warning">
Change Password
</a>

</div>

</div>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>