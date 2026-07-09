<?php
session_start();
include("includes/db.php");

/* Login Check */
if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Government Schemes | Agro Web</title>
    

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f5f5f5;
        }

        .navbar{
            background:#1B5E20;
        }

        .scheme-card{
            transition:0.3s;
            border:none;
            border-radius:15px;
        }

        .scheme-card:hover{
            transform:translateY(-5px);
        }

        .page-title{
            color:#1B5E20;
            font-weight:bold;
        }

    </style>

</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-dark">

    <div class="container">

        <a class="navbar-brand fw-bold" href="dashboard.php">
            🌱 Agro Web
        </a>

        <div class="ms-auto">
            <a href="dashboard.php" class="btn btn-light me-2">
                Dashboard
            </a>

            <a href="logout.php" class="btn btn-danger">
                Logout
            </a>
        </div>

    </div>

</nav>

<!-- Title -->

<div class="container mt-5">

    <h2 class="text-center page-title mb-4">
        Government Schemes For Farmers
    </h2>

    <div class="row">

<?php

$query = mysqli_query($conn,"SELECT * FROM schemes");

if(mysqli_num_rows($query) == 0)
{
    mysqli_query($conn, "INSERT INTO schemes(title,benefits,eligibility,apply_link) VALUES
    ('PM-KISAN Samman Nidhi',
    '₹6000 per year financial assistance to eligible farmers.',
    'All eligible farmer families.',
    'https://pmkisan.gov.in/'),

    ('Pradhan Mantri Fasal Bima Yojana',
    'Crop insurance against natural calamities.',
    'All farmers growing notified crops.',
    'https://pmfby.gov.in/'),

    ('Kisan Credit Card',
    'Low-interest agricultural loans.',
    'Farmers, dairy and fisheries.',
    'https://www.myscheme.gov.in/'),

    ('Soil Health Card Scheme',
    'Free soil testing and fertilizer recommendations.',
    'All Indian farmers.',
    'https://soilhealth.dac.gov.in/'),

    ('PM Kusum Yojana',
    'Subsidy for solar pumps and solar plants.',
    'Individual farmers and cooperatives.',
    'https://pmkusum.mnre.gov.in/'),

    ('e-NAM',
    'Online agriculture market for better crop prices.',
    'Registered farmers and traders.',
    'https://www.enam.gov.in/'),

    ('National Horticulture Mission',
    'Support for horticulture crop cultivation.',
    'Farmers engaged in horticulture.',
    'https://nhb.gov.in/'),

    ('Rashtriya Krishi Vikas Yojana',
    'Financial support for agriculture development.',
    'Eligible farmers and organizations.',
    'https://rkvy.nic.in/')
    ");

    $query = mysqli_query($conn, "SELECT * FROM schemes");
}
if(mysqli_num_rows($query) > 0)
{
    while($row = mysqli_fetch_assoc($query))
    {
?>

        <div class="col-md-4 mb-4">

            <div class="card shadow scheme-card h-100">

                <div class="card-body">

                    <h4 class="card-title text-success">
                        <?php echo $row['title']; ?>
                    </h4>

                    <hr>

                    <h6>Benefits</h6>

                    <p>
                        <?php echo $row['benefits']; ?>
                    </p>

                    <h6>Eligibility</h6>

                    <p>
                        <?php echo $row['eligibility']; ?>
                    </p>

                </div>

                <div class="card-footer bg-white border-0">

                    <a
                    href="<?php echo $row['apply_link']; ?>"
                    target="_blank"
                    class="btn btn-success w-100">

                    Apply Now

                    </a>

                </div>

            </div>

        </div>

<?php
    }
}
else
{
?>

<div class="col-12">

    <div class="alert alert-warning text-center">
        No Government Schemes Available
    </div>

</div>

<?php
}
?>

    </div>

</div>

</body>
</html>