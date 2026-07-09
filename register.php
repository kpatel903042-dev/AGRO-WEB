<?php

session_start();
include("includes/db.php");

if(isset($_POST['register']))
{
    $fullname = $_POST['fullname'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $state = $_POST['state'];
    $district = $_POST['district'];
    $village = $_POST['village'];
    $farm_size = $_POST['farm_size'];

    $insert = mysqli_query(
        $conn,
        "INSERT INTO users(fullname,mobile,email,password,state,district,village,farm_size)
        VALUES('$fullname','$mobile','$email','$password','$state','$district','$village','$farm_size')"
    );

    if($insert)
    {
        echo "<script>
        alert('Registration Successful');
        window.location='login.php';
        </script>";
    }
    else
    {
        echo "<div class='alert alert-danger'>Registration Failed</div>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register - Agro Web</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">

</head>

<body style="background:#f4f6f9;">

<div class="container mt-5 mb-5">

<div class="row justify-content-center">

<div class="col-md-7">

<div class="card shadow">

<div class="card-header bg-success text-white text-center">
<h3>🌱 Farmer Registration</h3>
</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">
<label>Full Name</label>
<input type="text" name="fullname" class="form-control" required>
</div>

<div class="mb-3">
<label>Mobile Number</label>
<input type="text" name="mobile" class="form-control" required>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<div class="mb-3">
<label>State</label>
<input type="text" name="state" class="form-control">
</div>

<div class="mb-3">
<label>District</label>
<input type="text" name="district" class="form-control">
</div>

<div class="mb-3">
<label>Village</label>
<input type="text" name="village" class="form-control">
</div>

<div class="mb-3">
<label>Farm Size (Acres)</label>
<input type="text" name="farm_size" class="form-control">
</div>

<button type="submit" name="register" class="btn btn-success w-100">
Register
</button>

</form>

<div class="text-center mt-3">
<a href="login.php">Already have an account? Login</a>
</div>

</div>

</div>

</div>

</div>

</div>

</body>
</html>