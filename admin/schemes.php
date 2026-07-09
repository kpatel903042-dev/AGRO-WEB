<?php
include("../includes/db.php");

$result = mysqli_query($conn,"SELECT * FROM schemes");
?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Schemes</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2>Government Schemes</h2>

<table class="table table-bordered">

<tr>

<th>ID</th>
<th>Scheme Name</th>
<th>Benefits</th>
<th>Eligibility</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['benefits']; ?></td>

<td><?php echo $row['eligibility']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>