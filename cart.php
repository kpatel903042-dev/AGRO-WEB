<?php

session_start();
include("includes/db.php");

if(isset($_GET['id']))
{
$product_id=$_GET['id'];

$_SESSION['cart'][]=$product_id;
}

$total=0;

?>

<!DOCTYPE html>
<html>
<head>
<title>Cart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>My Cart</h2>

<table class="table table-bordered">

<tr>

<th>Product</th>
<th>Price</th>

</tr>

<?php

if(isset($_SESSION['cart']))
{

foreach($_SESSION['cart'] as $id)
{

$q=mysqli_query($conn,
"SELECT * FROM products WHERE id='$id'");

$row=mysqli_fetch_assoc($q);

$total += $row['price'];

?>

<tr>

<td>
<?php echo $row['name']; ?>
</td>

<td>
₹<?php echo $row['price']; ?>
</td>

</tr>

<?php

}

}

?>

<tr>

<td>
<b>Total</b>
</td>

<td>
<b>₹<?php echo $total; ?></b>
</td>

</tr>

</table>

<a href="checkout.php"
class="btn btn-success">

Proceed To Checkout

</a>

</div>

</body>
</html>