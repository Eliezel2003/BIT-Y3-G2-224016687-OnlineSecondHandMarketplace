<?php

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$errors = [];
$success = '';

// Send a message
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $listingId = filter_input(INPUT_POST, 'listing_id', FILTER_VALIDATE_INT);
    $body = trim($_POST['body'] ?? '');

    if (!$listingId || $listingId < 1) {
        $errors[] = 'Please select a valid product.';
    }

    if ($body === '' || strlen($body) > 5000) {
        $errors[] = 'Message must contain between 1 and 5000 characters.';
    }

    if (empty($errors)) {

        // Find the product and its seller
        $stmt = $pdo->prepare("
            SELECT listing_id, seller_id
            FROM listings
            WHERE listing_id = :listing_id
              AND status = 'available'
        ");

        $stmt->execute([
            ':listing_id' => $listingId
        ]);

        $listing = $stmt->fetch();

        if (!$listing) {
            $errors[] = 'Product not found or unavailable.';
        } elseif ((int)$listing['seller_id'] === $userId) {
            $errors[] = 'You cannot send a message to yourself about your own product.';
        } else {

            $receiverId = (int)$listing['seller_id'];

            // Insert message
            $stmt = $pdo->prepare("
                INSERT INTO messages
                (listing_id, sender_id, receiver_id, body)
                VALUES
                (:listing_id, :sender_id, :receiver_id, :body)
            ");

            $stmt->execute([
                ':listing_id' => $listingId,
                ':sender_id' => $userId,
                ':receiver_id' => $receiverId,
                ':body' => $body
            ]);

            header('Location: messages.php?sent=1');
            exit;
        }
    }
}

// Success notification
if (isset($_GET['sent'])) {
    $success = 'Your message was sent successfully!';
}

// Get available products for the message form
$stmt = $pdo->query("
    SELECT listing_id, title
    FROM listings
    WHERE status = 'available'
    ORDER BY title ASC
");

$products = $stmt->fetchAll();

// Get received and sent messages
$stmt = $pdo->prepare("
    SELECT
        m.message_id,
        m.body,
        m.sent_at,
        m.listing_id,
        m.sender_id,
        m.receiver_id,
        l.title,
        sender.username AS sender_name,
        receiver.username AS receiver_name
    FROM messages m
    INNER JOIN listings l
        ON m.listing_id = l.listing_id
    INNER JOIN users sender
        ON m.sender_id = sender.user_id
    INNER JOIN users receiver
        ON m.receiver_id = receiver.user_id
    WHERE m.sender_id = :sender_id
       OR m.receiver_id = :receiver_id
    ORDER BY m.sent_at DESC
");

$stmt->execute([
    ':sender_id' => $userId,
    ':receiver_id' => $userId
]);

$messages = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Messages - SecondLife Marketplace</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<main class="dashboard">

    <h1>My Messages</h1>

    <p>
        Communicate with buyers and sellers about products.
    </p>

    <p>
        <a href="dashboard.php">Dashboard</a> |
        <a href="listings.php">Browse Products</a>
    </p>

    <?php if ($success): ?>
        <p class="success"><?= e($success) ?></p>
    <?php endif; ?>

    <?php foreach ($errors as $error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endforeach; ?>


    <!-- SEND MESSAGE FORM -->

    <section class="profile-card">

        <h2>Send a Message to a Seller</h2>

        <form method="POST" action="messages.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrf_token()) ?>"
            >

            <label for="listing_id">Select Product</label>

            <select name="listing_id" id="listing_id" required>

                <option value="">Choose a product</option>

                <?php foreach ($products as $product): ?>

                    <option value="<?= (int)$product['listing_id'] ?>">
                        <?= e($product['title']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label for="body">Your Message</label>

            <textarea
                name="body"
                id="body"
                rows="5"
                maxlength="5000"
                placeholder="Write your message here..."
                required
            ></textarea>

            <button type="submit">
                Send Message
            </button>

        </form>

    </section>


    <!-- MESSAGE HISTORY -->

    <section class="profile-card">

        <h2>Message History</h2>

        <?php if (empty($messages)): ?>

            <p>You have no messages yet.</p>

        <?php else: ?>

            <?php foreach ($messages as $message): ?>

                <div class="action-card">

                    <h3>
                        <?= e($message['title']) ?>
                    </h3>

                    <p>
                        <strong>From:</strong>
                        <?= e($message['sender_name']) ?>
                    </p>

                    <p>
                        <strong>To:</strong>
                        <?= e($message['receiver_name']) ?>
                    </p>

                    <p>
                        <strong>Message:</strong>
                    </p>

                    <p><?= nl2br(e($message['body'])) ?></p>

                    <p>
                        <small>
                            <?= e($message['sent_at']) ?>
                        </small>
                    </p>

                    <?php if ((int)$message['receiver_id'] === $userId): ?>

                        <span>Received message</span>

                    <?php else: ?>

                        <span>Sent message</span>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </section>

</main>

</body>
</html>