
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireRole('admin');

$conn = connectDB();
$events = $conn->query("SELECT * FROM events ORDER BY event_date ASC")->fetchAll();
$message = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - EConnect</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
<main class="container">
    <section class="panel">
        <h1>Admin Area</h1>

        <?php if ($message): ?>
            <p class="notice"><?= e($message) ?></p>
        <?php endif; ?>

        <p>
            <a href="event-create.php">Create Event</a> |
            <a href="../inquiries/admin.php">Manage Inquiries</a> |
            <a href="../index.php">Back to Events</a>
        </p>

        <h2>Manage Events</h2>

        <?php if (count($events) === 0): ?>
            <p>No events have been created.</p>
        <?php else: ?>
            <?php foreach ($events as $event): ?>
                <article class="panel">
                    <h3><?= e($event['event_name']) ?></h3>
                    <p><?= e(date('M j, Y g:i A', strtotime($event['event_date']))) ?></p>
                    <p><?= e($event['venue']) ?></p>
                    <p>
                        <?= e((string)$event['available_tickets']) ?>
                        of
                        <?= e((string)$event['ticket_capacity']) ?>
                        tickets available
                    </p>
                    <a href="event-edit.php?id=<?= e((string)$event['event_id']) ?>">Edit Event</a> |
                    <a href="event-delete.php?id=<?= e((string)$event['event_id']) ?>">Delete Event</a>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
