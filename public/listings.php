<?php

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

$userId = $_SESSION['user_id'] ?? null;

$stmt = $pdo->query("
    SELECT
        listings.*,
        users.username
    FROM listings
    INNER JOIN users
        ON listings.seller_id = users.user_id
    WHERE listings.status = 'available'
    ORDER BY listings.created_at DESC
");

$listings = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Products - SecondLife Marketplace</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<main class="dashboard">

    <h1>Available Products</h1>

    <p>
        <a href="index.php">Home</a> |
        <a href="dashboard.php">Dashboard</a> |
        <a href="create-listing.php">Sell a Product</a>
    </p>

    <?php if (isset($_GET['created'])): ?>
        <p class="success">Product successfully published!</p>
    <?php endif; ?>

    <?php if (isset($_GET['updated'])): ?>
        <p class="success">Product successfully updated!</p>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <p class="success">Product successfully deleted!</p>
    <?php endif; ?>


    <!-- LIVE SEARCH -->

    <section class="profile-card">

        <h2>Search Products</h2>

        <input
            type="search"
            id="searchInput"
            placeholder="Search by product name, category or description..."
            autocomplete="off"
        >

        <p id="searchStatus" aria-live="polite">
            Showing all available products.
        </p>

    </section>


    <!-- PRODUCT RESULTS -->

    <section>

        <div class="action-container" id="productContainer">

            <?php foreach ($listings as $listing): ?>

                <div class="action-card">

                    <h2><?= e($listing['title']) ?></h2>

                    <p><?= e($listing['description']) ?></p>

                    <p>
                        <strong>Price:</strong>
                        <?= number_format((float)$listing['price'], 2) ?> RWF
                    </p>

                    <p>
                        <strong>Category:</strong>
                        <?= e($listing['category']) ?>
                    </p>

                    <p>
                        <strong>Seller:</strong>
                        <?= e($listing['username']) ?>
                    </p>

                    <?php if ($userId !== null &&
                        (int)$listing['seller_id'] === (int)$userId): ?>

                        <a href="edit-listing.php?id=<?= (int)$listing['listing_id'] ?>">
                            Edit
                        </a>

                        <form method="POST"
                              action="delete-listing.php"
                              onsubmit="return confirm('Are you sure you want to delete this product?');">

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= e(csrf_token()) ?>"
                            >

                            <input
                                type="hidden"
                                name="listing_id"
                                value="<?= (int)$listing['listing_id'] ?>"
                            >

                            <button type="submit">Delete</button>

                        </form>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        </div>

    </section>

</main>

<script src="js/app.js" defer></script>

</body>
</html>