<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Agro Web</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

    body{
        font-family: Arial, sans-serif;
    }

    .hero{
        background: linear-gradient(rgba(0,0,0,.5),rgba(0,0,0,.5)),
        url('https://images.unsplash.com/photo-1500937386664-56d1dfef3854');
        background-size: cover;
        background-position:center;
        height:90vh;
        color:white;
        display:flex;
        align-items:center;
        justify-content:center;
        text-align:center;
    }

    .feature-card{
        transition:.3s;
    }

    .feature-card:hover{
        transform:translateY(-8px);
    }

    footer{
        background:#1B5E20;
        color:white;
        padding:20px;
        text-align:center;
    }

    </style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">

        <a class="navbar-brand fw-bold" href="#">
            🌱 Agro Web
        </a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="#about">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#features">Features</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="login.php">Login</a>
                </li>

                <li class="nav-item">
                    <a class="btn btn-light ms-2" href="register.php">
                        Register
                    </a>
                </li>

            </ul>

        </div>

    </div>
</nav>

<section class="hero">

    <div>

        <h1 class="display-4 fw-bold">
            Smart Agriculture Management System
        </h1>

        <p class="lead">
            Empowering Farmers with Technology
        </p>

        <a href="register.php" class="btn btn-success btn-lg">
            Get Started
        </a>

    </div>

</section>

<section id="about" class="container py-5">

    <h2 class="text-center mb-4">
        About Agro Web
    </h2>

    <p class="text-center">
        Agro Web is a smart farming platform where farmers can
        access government schemes, buy fertilizers and seeds,
        get crop recommendations, weather updates and AI based
        farming assistance.
    </p>

</section>

<section id="features" class="container py-5">

    <h2 class="text-center mb-5">
        Our Features
    </h2>

    <div class="row g-4">

    <div class="col-md-4">
        <a href="assistant.php" style="text-decoration:none;color:black;">
            <div class="card feature-card shadow">
                <div class="card-body text-center">
                    <h4>🤖 AI Assistant</h4>
                    <p>Smart farming guidance.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="schemes.php" style="text-decoration:none;color:black;">
            <div class="card feature-card shadow">
                <div class="card-body text-center">
                    <h4>🌾 Government Schemes</h4>
                    <p>Latest farmer schemes.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="products.php" style="text-decoration:none;color:black;">
            <div class="card feature-card shadow">
                <div class="card-body text-center">
                    <h4>🛒 Marketplace</h4>
                    <p>Buy soil, fertilizers and seeds.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="recommendation.php" style="text-decoration:none;color:black;">
            <div class="card feature-card shadow">
                <div class="card-body text-center">
                    <h4>🌱 Crop Recommendation</h4>
                    <p>Best crop suggestions.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="weather.php" style="text-decoration:none;color:black;">
            <div class="card feature-card shadow">
                <div class="card-body text-center">
                    <h4>🌦 Weather Updates</h4>
                    <p>Live weather forecast.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="market_price.php" style="text-decoration:none;color:black;">
            <div class="card feature-card shadow">
                <div class="card-body text-center">
                    <h4>📈 Market Prices</h4>
                    <p>Latest crop market rates.</p>
                </div>
            </div>
        </a>
    </div>

</div>
</section>

<section class="bg-light py-5">

    <div class="container text-center">

        <h2>Contact Us</h2>

        <p>Email : agro.web@gmail.com</p>

        <p>Phone : +91 9876543210</p>

    </div>

</section>

<footer>
    © 2026 Agro Web | Smart Farming Portal
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>