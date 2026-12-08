<?php
require_once __DIR__ . '/../config/database.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SecondLife Marketplace</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<!-- NAVIGATION BAR -->
<header>
    <nav class="navbar">

        <div class="logo">
            SecondLife
        </div>

        <ul class="nav-links" id="navLinks">
            <li><a href="index.php">Home</a></li>
            <li><a href="#products">Products</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php" class="register-btn">Register</a></li>
        </ul>

        <button class="menu-btn" id="menuBtn">☰</button>

    </nav>
</header>


<!-- HERO SECTION -->
<section class="hero">

    <div class="hero-content">

        <h1>Buy and Sell Second-Hand Products</h1>

        <p>
            Discover affordable products and give used items
            a second life.
        </p>

        <a href="#products" class="main-btn">
            Explore Products
        </a>

    </div>

</section>


<!-- SEARCH SECTION -->
<section class="search-section">

    <h2>Find What You Need</h2>

    <input
        type="text"
        id="searchInput"
        placeholder="Search products..."
    >

</section>


<!-- PRODUCTS SECTION -->
<section class="products" id="products">

    <h2>Available Products</h2>

    <div class="product-container" id="productContainer">

        <div class="product-card">
            <div class="product-image">📱</div>
            <h3>Samsung Galaxy Phone</h3>
            <p>Good condition smartphone.</p>
            <h4>120,000 RWF</h4>
            <button>View Details</button>
        </div>

        <div class="product-card">
            <div class="product-image">💻</div>
            <h3>HP Laptop</h3>
            <p>Used laptop for students.</p>
            <h4>250,000 RWF</h4>
            <button>View Details</button>
        </div>

        <div class="product-card">
            <div class="product-image">🚲</div>
            <h3>Mountain Bicycle</h3>
            <p>Second-hand bicycle.</p>
            <h4>85,000 RWF</h4>
            <button>View Details</button>
        </div>

        <div class="product-card">
            <div class="product-image">🪑</div>
            <h3>Office Chair</h3>
            <p>Comfortable office chair.</p>
            <h4>45,000 RWF</h4>
            <button>View Details</button>
        </div>

    </div>

    <p id="noResults" hidden>No products found.</p>

</section>


<!-- ABOUT SECTION -->
<section class="about" id="about">

    <h2>About SecondLife Marketplace</h2>

    <p>
        SecondLife Marketplace connects buyers and sellers
        through a simple and secure online platform.

        Users can advertise products, communicate with sellers
        and report suspicious listings.
    </p>

</section>


<!-- FOOTER -->
<footer>

    <p>
        &copy; 2026 SecondLife Marketplace.
        All Rights Reserved.
    </p>

</footer>

<script src="js/app.js"></script>

</body>
</html>