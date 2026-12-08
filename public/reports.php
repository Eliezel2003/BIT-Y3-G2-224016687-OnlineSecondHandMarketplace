<?php

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$errors = [];

// Submit a report
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $listingId = filter_input(INPUT_POST, 'listing_id', FILTER_VALIDATE_INT);
    $reason = trim($_POST['reason'] ?? '');

    if (!$listingId || $listingId < 1) {
        $errors[] = 'Please select a valid product.';
    }

    if ($reason === '' || strlen($reason) > 2000) {
        $errors[] = 'Report reason is required and must not exceed 2000 characters.';
    }

    if (empty($errors)) {

        // Check whether the product exists
        $stmt = $pdo->prepare("
            SELECT listing_id, seller_id
            FROM listings
            WHERE listing_id = :listing_id
        ");

        $stmt->execute([
            ':listing_id' => $listingId
        ]);

        $listing = $stmt->fetch();

        if (!$listing) {
            $errors[] = 'Product does not exist.';
        } elseif ((int)$listing['seller_id'] === $userId) {
            $errors[] = 'You cannot report your own product.';
        } else {

            // Save report
            $stmt = $pdo->prepare("
                INSERT INTO reports
                (listing_id, reported_by, reason, status)
                VALUES
                (:listing_id, :reported_by, :reason, 'pending')
            ");

            $stmt->execute([
                ':listing_id' => $listingId,
                ':reported_by' => $userId,
                ':reason' => $reason
            ]);

            header('Location: reports.php?submitted=1');
            exit;
        }
    }
}

// Get products for reporting
$stmt = $pdo->query("
    SELECT listing_id, title
    FROM listings
    ORDER BY created_at DESC
");

$products = $stmt->fetchAll();

// Get reports submitted by the current user
$stmt = $pdo->prepare("
    SELECT
        r.report_id,
        r.reason,
        r.status,
        r.created_at,
        l.title
    FROM reports r
    INNER JOIN listings l
        ON r.listing_id = l.listing_id
    WHERE r.reported_by = :reported_by
    ORDER BY r.created_at DESC
");

$stmt->execute([
    ':reported_by' => $userId
]);

$reports = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - SecondLife Marketplace</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<main class="dashboard">

    <h1>Product Reports</h1>

    <p>Report suspicious or inappropriate products.</p>

    <p>
        <a href="dashboard.php">Dashboard</a> |
        <a href="listings.php">Products</a>
    </p>

    <?php if (isset($_GET['submitted'])): ?>
        <p class="success">Your report was submitted successfully.</p>
    <?php endif; ?>

    <?php foreach ($errors as $error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endforeach; ?>


    <!-- REPORT FORM -->

    <section class="profile-card">

        <h2>Submit a Report</h2>

        <form method="POST" action="reports.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrf_token()) ?>"
            >

            <label for="listing_id">Select Product</label>

            <select name="listing_id" id="listing_id" required>

                <option value="">Choose product</option>

                <?php foreach ($products as $product): ?>

                    <option value="<?= (int)$product['listing_id'] ?>">
                        <?= e($product['title']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label for="reason">Reason for Reporting</label>

            <textarea
                name="reason"
                id="reason"
                rows="5"
                maxlength="2000"
                placeholder="Explain why you are reporting this product..."
                required
            ></textarea>

            <button type="submit">Submit Report</button>

        </form>

    </section>


    <!-- USER REPORT HISTORY -->

    <section class="profile-card">

        <h2>My Submitted Reports</h2>

        <?php if (empty($reports)): ?>

            <p>You have not submitted any reports.</p>

        <?php else: ?>

            <?php foreach ($reports as $report): ?>

                <div class="action-card">

                    <h3><?= e($report['title']) ?></h3>

                    <p>
                        <strong>Reason:</strong>
                        <?= nl2br(e($report['reason'])) ?>
                    </p>

                    <p>
                        <strong>Status:</strong>
                        <?= e($report['status']) ?>
                    </p>

                    <p>
                        <strong>Date:</strong>
                        <?= e($report['created_at']) ?>
                    </p>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </section>

</main>

</body>
</html>