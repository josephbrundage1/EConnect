
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireRole('admin');

$conn = connectDB();
$eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eventId = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);

    if (!$eventId || $eventId < 1) {
        header('Location: index.php');
        exit;
    }

    try {
        $conn->beginTransaction();

        $lock = $conn->prepare("SELECT event_id FROM events WHERE event_id = ? FOR UPDATE");
        $lock->execute([$eventId]);

        if (!$lock->fetch()) {
            throw new RuntimeException('Event not found.');
        }

        $reservationStmt = $conn->prepare(
            "SELECT COUNT(*) FROM reservations WHERE event_id = ?"
        );
        $reservationStmt->execute([$eventId]);
        $reservationCount = (int)$reservationStmt->fetchColumn();

        if ($reservationCount > 0) {
            throw new RuntimeException('This event cannot be deleted because it has existing reservations.');
        }

        $delete = $conn->prepare("DELETE FROM events WHERE event_id = ?");
        $delete->execute([$eventId]);

        $conn->commit();

        setFlash('Event deleted successfully.');
        header('Location: index.php');
        exit;
    } catch (Throwable $error) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }

        $message = $error->getMessage();
    }
}

if (!$eventId || $eventId < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM events WHERE event_id = ?");
$stmt->execute([$eventId]);
$event = $stmt->fetch();

if (!$event) {
    http_response_code(404);
    exit('Event not found.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Event - EConnect</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
<main class="container">
    <section class="panel">
        <h1>Delete Event</h1>

        <?php if ($message): ?>
            <p class="notice"><?= e($message) ?></p>
        <?php endif; ?>

        <h2><?= e($event['event_name']) ?></h2>
        <p><?= e(date('M j, Y g:i A', strtotime($event['event_date']))) ?></p>
        <p><?= e($event['venue']) ?></p>

        <p>Are you sure you want to delete this event?</p>

        <form method="POST" onsubmit="return confirm('Are you sure you want to delete this event?');">
            <input type="hidden" name="event_id" value="<?= e((string)$eventId) ?>">
            <button type="submit">Delete Event</button>
        </form>

        <p><a href="index.php">Cancel and Return to Admin</a></p>
    </section>
</main>
</body>
</html>
