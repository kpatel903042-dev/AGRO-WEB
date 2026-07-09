<?php

session_start();
include("includes/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM orders WHERE user_id='$user_id' ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

    <title>My Orders</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <h2 class="mb-4">My Orders</h2>

    <table class="table table-bordered table-striped">

        <tr>
            <th>Order ID</th>
            <th>Total Amount</th>
            <th>Status</th>
        </tr>

        <?php

        if(mysqli_num_rows($result) > 0)
        {
            while($row = mysqli_fetch_assoc($result))
            {
        ?>

        <tr>

            <td>
                #<?php echo $row['id']; ?>
            </td>

            <td>
                ₹<?php echo $row['total_price']; ?>
            </td>

            <td>
                <?php echo $row['status']; ?>
            </td>

        </tr>

        <?php
            }
        }
        else
        {
        ?>

        <tr>
            <td colspan="3" class="text-center">
                No Orders Found
            </td>
        </tr>

        <?php
        }
        ?>

    </table>

</div>

</body>
</html>