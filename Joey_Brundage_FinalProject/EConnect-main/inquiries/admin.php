<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireRole('admin');

$conn = connectDB();
$errors = [];
$statuses = ['Open', 'In Progress', 'Resolved', 'Closed'];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inquiryId = filter_input(INPUT_POST, 'inquiry_id', FILTER_VALIDATE_INT);
    $status = $_POST['status'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $errors[] = 'Your session expired. Refresh the page and try again.';
    } elseif (!$inquiryId || $inquiryId < 1 || !in_array($status, $statuses, true)) {
        $errors[] = 'Invalid inquiry update.';
    } else {
        $stmt = $conn->prepare("UPDATE inquiries SET status = ? WHERE inquiry_id = ?");
        $stmt->execute([$status, $inquiryId]);
        setFlash('Inquiry status updated.');
        header('Location: admin.php');
        exit;
    }
}

$notice = getFlash();
$inquiries = $conn->query(
    "SELECT i.*, e.event_name
     FROM inquiries i
     LEFT JOIN events e ON i.event_id = e.event_id
     ORDER BY i.created_at DESC"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Inquiries - EConnect</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
<main class="container">
    <section class="panel">
        <h1>Booking Inquiries and Support</h1>
        <?php if ($notice): ?><p class="notice"><?= e($notice) ?></p><?php endif; ?>
        <?php foreach ($errors as $error): ?><p class="notice"><?= e($error) ?></p><?php endforeach; ?>

        <?php if (!$inquiries): ?>
            <p>No inquiries have been submitted.</p>
        <?php else: ?>
            <?php foreach ($inquiries as $inquiry): ?>
                <article class="panel" style="margin-top: 18px;">
                    <h2><?= e($inquiry['subject']) ?></h2>
                    <p><strong>From:</strong> <?= e($inquiry['name']) ?> (<?= e($inquiry['email']) ?>)</p>
                    <p><strong>Event:</strong> <?= e($inquiry['event_name'] ?? 'No event selected') ?></p>
                    <p><strong>Submitted:</strong> <?= e(date('M j, Y g:i A', strtotime($inquiry['created_at']))) ?></p>
                    <p><strong>Message:</strong></p>
                    <p><?= nl2br(e($inquiry['message'])) ?></p>
                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                        <input type="hidden" name="inquiry_id" value="<?= e((string)$inquiry['inquiry_id']) ?>">
                        <label for="status-<?= e((string)$inquiry['inquiry_id']) ?>">Status</label>
                        <select id="status-<?= e((string)$inquiry['inquiry_id']) ?>" name="status">
                            <?php foreach ($statuses as $status): ?>
                                <option value="<?= e($status) ?>" <?= $inquiry['status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit">Update Status</button>
                    </form>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
        <p><a href="../admin/index.php">Back to admin</a></p>
    </section>
</main>
</body>
</html>
