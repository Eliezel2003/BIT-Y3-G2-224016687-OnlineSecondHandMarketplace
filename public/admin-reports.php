<?php

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Only administrators can access this page
if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    exit('Access denied. Administrators only.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $reportId = filter_input(INPUT_POST, 'report_id', FILTER_VALIDATE_INT);
    $status = $_POST['status'] ?? '';

    $allowedStatuses = ['pending', 'reviewed', 'resolved'];

    if (!$reportId || !in_array($status, $allowedStatuses, true)) {
        exit('Invalid report information.');
    }

    $stmt = $pdo->prepare("
        UPDATE reports
        SET status = :status
        WHERE report_id = :report_id
    ");

    $stmt->execute([
        ':status' => $status,
        ':report_id' => $reportId
    ]);

    header('Location: admin-reports.php?updated=1');
    exit;
}

// Get all reports
$stmt = $pdo->query("
    SELECT
        r.report_id,
        r.reason,
        r.status,
        r.created_at,
        l.title,
        u.username AS reporter
    FROM reports r
    INNER JOIN listings l
        ON r.listing_id = l.listing_id
    INNER JOIN users u
        ON r.reported_by = u.user_id
    ORDER BY r.created_at DESC
");

$reports = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Reports - SecondLife</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<main class="dashboard">

    <h1>Administrator Report Management</h1>

    <p><a href="dashboard.php">Back to Dashboard</a></p>

    <?php if (isset($_GET['updated'])): ?>
        <p class="success">Report status updated successfully.</p>
    <?php endif; ?>

    <?php if (empty($reports)): ?>

        <p>No reports have been submitted.</p>

    <?php else: ?>

        <?php foreach ($reports as $report): ?>

            <div class="action-card">

                <h2><?= e($report['title']) ?></h2>

                <p>
                    <strong>Report ID:</strong>
                    <?= (int)$report['report_id'] ?>
                </p>

                <p>
                    <strong>Reported by:</strong>
                    <?= e($report['reporter']) ?>
                </p>

                <p>
                    <strong>Reason:</strong>
                    <?= nl2br(e($report['reason'])) ?>
                </p>

                <p>
                    <strong>Current Status:</strong>
                    <?= e($report['status']) ?>
                </p>

                <form method="POST" action="admin-reports.php">

                    <input type="hidden" name="csrf_token"
                           value="<?= e(csrf_token()) ?>">

                    <input type="hidden" name="report_id"
                           value="<?= (int)$report['report_id'] ?>">

                    <label>Update Status</label>

                    <select name="status" required>

                        <option value="pending"
                            <?= $report['status'] === 'pending' ? 'selected' : '' ?>>
                            Pending
                        </option>

                        <option value="reviewed"
                            <?= $report['status'] === 'reviewed' ? 'selected' : '' ?>>
                            Reviewed
                        </option>

                        <option value="resolved"
                            <?= $report['status'] === 'resolved' ? 'selected' : '' ?>>
                            Resolved
                        </option>

                    </select>

                    <button type="submit">Update Report</button>

                </form>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</main>

</body>
</html>