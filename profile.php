<?php
session_start();
include("includes/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn,
"SELECT * FROM users WHERE id='$user_id'");

$user = mysqli_fetch_assoc($query);

include("includes/header.php");
?>

<div class="container mt-5 mb-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow-lg border-0">

                <div class="card-header bg-success text-white text-center p-4">

                    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                         width="120"
                         class="rounded-circle bg-white p-2 mb-3">

                    <h2>👤 My Profile</h2>

                    <h5>
                        <?php echo $user['fullname']; ?>
                    </h5>

                    <small>Agro Web User Account</small>

                </div>

                <div class="card-body p-4">

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="fw-bold">
                                Full Name
                            </label>

                            <input type="text"
                                   class="form-control"
                                   value="<?php echo $user['fullname']; ?>"
                                   readonly>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="fw-bold">
                                Mobile Number
                            </label>

                            <input type="text"
                                   class="form-control"
                                   value="<?php echo $user['mobile']; ?>"
                                   readonly>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="fw-bold">
                                Email Address
                            </label>

                            <input type="text"
                                   class="form-control"
                                   value="<?php echo $user['email']; ?>"
                                   readonly>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="fw-bold">
                                State
                            </label>

                            <input type="text"
                                   class="form-control"
                                   value="<?php echo $user['state']; ?>"
                                   readonly>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="fw-bold">
                                District
                            </label>

                            <input type="text"
                                   class="form-control"
                                   value="<?php echo $user['district']; ?>"
                                   readonly>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="fw-bold">
                                Village
                            </label>

                            <input type="text"
                                   class="form-control"
                                   value="<?php echo $user['village']; ?>"
                                   readonly>

                        </div>

                        <div class="col-md-12 mb-3">

                            <label class="fw-bold">
                                Farm Size
                            </label>

                            <input type="text"
                                   class="form-control"
                                   value="<?php echo $user['farm_size']; ?> Acres"
                                   readonly>

                        </div>

                    </div>

                    <div class="row text-center mt-4">

                        <div class="col-md-4">
                            <div class="card bg-success text-white shadow">
                                <div class="card-body">
                                    <h5>Orders</h5>
                                    <h3>12</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card bg-primary text-white shadow">
                                <div class="card-body">
                                    <h5>Schemes</h5>
                                    <h3>4</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card bg-warning text-white shadow">
                                <div class="card-body">
                                    <h5>Products</h5>
                                    <h3>20</h3>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="text-center mt-4">

                        <a href="dashboard.php"
                           class="btn btn-success me-2">
                            Dashboard
                        </a>

                        <a href="logout.php"
                           class="btn btn-danger">
                            Logout
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include("includes/footer.php"); ?>