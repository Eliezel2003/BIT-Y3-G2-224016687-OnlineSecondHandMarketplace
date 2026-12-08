<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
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

    if ($category === '') {
        $errors[] = 'Please select a category.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO listings
            (seller_id, title, description, price, category, status)
            VALUES
            (:seller_id, :title, :description, :price, :category, 'available')
        ");

        $stmt->execute([
            ':seller_id' => (int)$_SESSION['user_id'],
            ':title' => $title,
            ':description' => $description,
            ':price' => $price,
            ':category' => $category
        ]);

        header('Location: listings.php?created=1');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sell a Product - SecondLife</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<main class="auth-container">
    <h1>Sell Your Product</h1>
    <p>Enter the details of the product you want to sell.</p>

    <?php foreach ($errors as $error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form method="POST" action="create-listing.php">

        <input type="hidden" name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <label>Product Title</label>
        <input type="text" name="title"
               value="<?= e($_POST['title'] ?? '') ?>" required>

        <label>Description</label>
        <textarea name="description" required><?= e($_POST['description'] ?? '') ?></textarea>

        <label>Price (RWF)</label>
        <input type="number" name="price" min="1" step="0.01"
               value="<?= e($_POST['price'] ?? '') ?>" required>

        <label>Category</label>
        <select name="category" required>
            <option value="">Choose category</option>
            <?php
            $categories = ['Electronics', 'Clothing', 'Furniture', 'Books', 'Vehicles', 'Other'];
            foreach ($categories as $category):
            ?>
                <option value="<?= e($category) ?>"
                    <?= (($_POST['category'] ?? '') === $category) ? 'selected' : '' ?>>
                    <?= e($category) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Publish Product</button>
    </form>

    <p><a href="dashboard.php">Back to Dashboard</a></p>
</main>

</body>
</html>