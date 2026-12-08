<?php

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

// 1. PROTECT DASHBOARD
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];

// 2. GET USER INFORMATION
$stmt = $pdo->prepare("
    SELECT user_id, username, email, role, created_at
    FROM users
    WHERE user_id = :user_id
");

$stmt->execute([
    ':user_id' => $userId
]);

$user = $stmt->fetch();

if (!$user) {
    $_SESSION = [];
    session_destroy();

    header('Location: login.php');
    exit;
}

// 3. COUNT USER PRODUCTS
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM listings
    WHERE seller_id = :user_id
");

$stmt->execute([
    ':user_id' => $userId
]);

$totalListings = (int) $stmt->fetchColumn();


// 4. COUNT USER MESSAGES
// Use different placeholders to avoid PDO HY093 errors.

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM messages
    WHERE sender_id = :sender_id
       OR receiver_id = :receiver_id
");

$stmt->execute([
    ':sender_id' => $userId,
    ':receiver_id' => $userId
]);

$totalMessages = (int) $stmt->fetchColumn();


// 5. COUNT USER REPORTS
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM reports
    WHERE reported_by = :user_id
");

$stmt->execute([
    ':user_id' => $userId
]);

$totalReports = (int) $stmt->fetchColumn();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>User Dashboard - SecondLife Marketplace</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<!-- NAVIGATION BAR -->

<header>

    <nav class="navbar">

        <div class="logo">
            SecondLife
        </div>

        <ul class="nav-links">

            <li>
                <a href="index.php">Home</a>
            </li>

            <li>
                <a href="listings.php">Products</a>
            </li>

            <li>
                <a href="messages.php">Messages</a>
            </li>

            <li>

                <form method="POST" action="logout.php">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e(csrf_token()) ?>"
                    >

                    <button type="submit" class="logout-btn">
                        Logout
                    </button>

                </form>

            </li>

        </ul>

    </nav>

</header>


<!-- MAIN DASHBOARD -->

<main class="dashboard">


    <!-- WELCOME SECTION -->

    <section class="welcome">

        <h1>
            Welcome, <?= e($user['username']) ?>!
        </h1>

        <p>
            Welcome to your SecondLife Marketplace dashboard.
            Manage your products and communicate with buyers.
        </p>

    </section>


    <!-- USER PROFILE -->

    <section class="profile-card">

        <h2>My Account Information</h2>

        <p>
            <strong>User ID:</strong>
            <?= (int) $user['user_id'] ?>
        </p>

        <p>
            <strong>Username:</strong>
            <?= e($user['username']) ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?= e($user['email']) ?>
        </p>

        <p>
            <strong>Role:</strong>
            <?= e($user['role']) ?>
        </p>

        <p>
            <strong>Registered Date:</strong>
            <?= e($user['created_at']) ?>
        </p>

    </section>


    <!-- DASHBOARD STATISTICS -->

    <section class="dashboard-stats">

        <div class="stat-card">

            <h2><?= $totalListings ?></h2>

            <p>My Products</p>

        </div>


        <div class="stat-card">

            <h2><?= $totalMessages ?></h2>

            <p>My Messages</p>

        </div>


        <div class="stat-card">

            <h2><?= $totalReports ?></h2>

            <p>My Reports</p>

        </div>

    </section>


    <!-- QUICK ACTIONS -->

    <section class="dashboard-actions">

        <h2>Quick Actions</h2>

        <div class="action-container">


            <a href="create-listing.php" class="action-card">

                <h3>+ Sell a Product</h3>

                <p>
                    Create a new product listing.
                </p>

            </a>


            <a href="listings.php" class="action-card">

                <h3>Browse Products</h3>

                <p>
                    Explore available second-hand products.
                </p>

            </a>


            <a href="messages.php" class="action-card">

                <h3>My Messages</h3>

                <p>
                    Communicate with buyers and sellers.
                </p>

            </a>


            <a href="reports.php" class="action-card">

                <h3>My Reports</h3>

                <p>
                    View your submitted reports.
                </p>

            </a>

        </div>

    </section>


</main>


<!-- FOOTER -->

<footer>

    <p>
        &copy; 2026 SecondLife Marketplace.
        All Rights Reserved.
    </p>

</footer>

</body>

</html>