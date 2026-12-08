<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

verify_csrf();

$listingId = filter_input(INPUT_POST, 'listing_id', FILTER_VALIDATE_INT);

if (!$listingId || $listingId < 1) {
    exit('Invalid product ID.');
}

$userId = (int)$_SESSION['user_id'];

$stmt = $pdo->prepare("
    DELETE FROM listings
    WHERE listing_id = :listing_id
      AND seller_id = :seller_id
");

$stmt->execute([
    ':listing_id' => $listingId,
    ':seller_id' => $userId
]);

if ($stmt->rowCount() === 0) {
    http_response_code(404);
    exit('Product not found or you do not have permission to delete it.');
}

header('Location: listings.php?deleted=1');
exit;