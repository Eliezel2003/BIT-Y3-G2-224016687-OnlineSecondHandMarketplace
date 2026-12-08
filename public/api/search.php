<?php

require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json; charset=UTF-8');

try {

    $search = trim($_GET['q'] ?? '');

    if (strlen($search) > 100) {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Search query is too long.'
        ]);

        exit;
    }

    $stmt = $pdo->prepare("
        SELECT
            l.listing_id,
            l.title,
            l.description,
            l.price,
            l.category,
            l.seller_id,
            u.username
        FROM listings l
        INNER JOIN users u
            ON l.seller_id = u.user_id
        WHERE l.status = 'available'
          AND (
              l.title LIKE :title_search
              OR l.category LIKE :category_search
              OR l.description LIKE :description_search
          )
        ORDER BY l.created_at DESC
        LIMIT 50
    ");

    $keyword = '%' . $search . '%';

    $stmt->execute([
        ':title_search' => $keyword,
        ':category_search' => $keyword,
        ':description_search' => $keyword
    ]);

    $products = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'count' => count($products),
        'products' => $products
    ]);

} catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to search products.'
    ]);
}