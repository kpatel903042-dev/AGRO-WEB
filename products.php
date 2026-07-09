<?php
session_start();
include("includes/db.php");

$result = mysqli_query($conn,"SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
<title>Marketplace</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h2 class="text-center mb-4">Agro Marketplace</h2>

<div class="row">

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<div class="col-md-4 mb-4">

<div class="card shadow">

<img src="assets/images/<?php echo $row['image']; ?>"
class="card-img-top"
height="250">

<div class="card-body">

<h4><?php echo $row['name']; ?></h4>

<p>Category:
<?php echo $row['category']; ?>
</p>

<h5>₹<?php echo $row['price']; ?></h5>

<a href="cart.php?id=<?php echo $row['id']; ?>"
class="btn btn-success">
Add To Cart
</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>