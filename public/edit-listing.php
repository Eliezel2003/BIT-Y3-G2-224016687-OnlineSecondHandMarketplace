<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = (int)$_SESSION['user_id'];
$listingId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$listingId || $listingId < 1) {
    exit('Invalid product ID.');
}

$stmt = $pdo->prepare("
    SELECT *
    FROM listings
    WHERE listing_id = :listing_id
      AND seller_id = :seller_id
");

$stmt->execute([
    ':listing_id' => $listingId,
    ':seller_id' => $userId
]);

$listing = $stmt->fetch();

if (!$listing) {
    http_response_code(404);
    exit('Product not found or you do not have permission to edit it.');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $category = trim($_POST['category'] ?? '');

    if (strlen($title) < 3 || strlen($title) > 150) {
        $errors[] = 'Title must contain between 3 and 150 characters.';
    }

    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    if (!is_numeric($price) || (float)$price <= 0) {
        $errors[] = 'Enter a valid price greater than zero.';
    }

    $categories = ['Electronics', 'Clothing', 'Furniture', 'Books', 'Vehicles', 'Other'];

    if (!in_array($category, $categories, true)) {
        $errors[] = 'Please select a valid category.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            UPDATE listings
            SET title = :title,
                description = :description,
                price = :price,
                category = :category
            WHERE listing_id = :listing_id
              AND seller_id = :seller_id
        ");

        $stmt->execute([
            ':title' => $title,
            ':description' => $description,
            ':price' => $price,
            ':category' => $category,
            ':listing_id' => $listingId,
            ':seller_id' => $userId
        ]);

        header('Location: listings.php?updated=1');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - SecondLife</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<main class="auth-container">

    <h1>Edit Product</h1>

    <?php foreach ($errors as $error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form method="POST">

        <input type="hidden" name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <label>Product Title</label>
        <input type="text" name="title"
               value="<?= e($_POST['title'] ?? $listing['title']) ?>" required>

        <label>Description</label>
        <textarea name="description" required><?= e($_POST['description'] ?? $listing['description']) ?></textarea>

        <label>Price (RWF)</label>
        <input type="number" name="price" min="1" step="0.01"
               value="<?= e($_POST['price'] ?? $listing['price']) ?>" required>

        <label>Category</label>
        <?php $selectedCategory = $_POST['category'] ?? $listing['category']; ?>

        <select name="category" required>
            <?php foreach (['Electronics', 'Clothing', 'Furniture', 'Books', 'Vehicles', 'Other'] as $category): ?>
                <option value="<?= e($category) ?>"
                    <?= $selectedCategory === $category ? 'selected' : '' ?>>
                    <?= e($category) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Update Product</button>

    </form>

    <p><a href="listings.php">Back to Products</a></p>

</main>

</body>
</html>