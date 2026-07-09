<?php

session_start();
include("includes/db.php");

if(isset($_POST['place_order']))
{

$user_id=$_SESSION['user_id'];

$total=$_POST['total'];

mysqli_query($conn,

"INSERT INTO orders
(user_id,total_price,status)

VALUES

('$user_id',
'$total',
'Pending')

");

unset($_SESSION['cart']);

echo "<script>

alert('Order Placed Successfully');

window.location='orders.php';

</script>";

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Checkout</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Checkout</h2>

<form method="POST">

<div class="mb-3">

<label>Address</label>

<textarea
class="form-control"
required>
</textarea>

</div>

<div class="mb-3">

<label>Mobile Number</label>

<input
type="text"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Payment Method</label>

<select class="form-control">

<option>
Cash On Delivery
</option>

<option>
Online Payment
</option>

</select>

</div>

<input
type="hidden"
name="total"
value="1000">

<button
name="place_order"
class="btn btn-success">

Place Order

</button>

</form>

</div>

</body>
</html>