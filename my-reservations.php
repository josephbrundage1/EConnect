
<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin();

$user = currentUser();
$userId = $user['id'];

$conn = connectDB();

// Retrieve this user's reservations and event information.
$stmt = $conn->prepare(
    "SELECT
        reservations.reservation_id,
        reservations.quantity,
        reservations.reserved_at,
        events.event_name,
        events.event_date,
        events.venue
     FROM reservations
     JOIN events
        ON reservations.event_id = events.event_id
     WHERE reservations.user_id = ?
     ORDER BY reservations.reserved_at DESC"
);

$stmt->execute([$userId]);
$reservations = $stmt->fetchAll();

$message = getFlash();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reservations - EConnect</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>

<main class="container">

    <section class="panel">

        <h1>My Reservations</h1>

        <?php if ($message): ?>
            <p class="notice"><?= e($message) ?></p>
        <?php endif; ?>

        <?php if (count($reservations) === 0): ?>

            <p>You have not made any reservations yet.</p>

        <?php else: ?>

            <?php foreach ($reservations as $reservation): ?>

                <article class="panel">

                    <h2><?= e($reservation['event_name']) ?></h2>

                    <p>
                        <strong>Event Date:</strong>
                        <?= e(date('M j, Y g:i A', strtotime($reservation['event_date']))) ?>
                    </p>

                    <p>
                        <strong>Venue:</strong>
                        <?= e($reservation['venue']) ?>
                    </p>

                    <p>
                        <strong>Tickets Reserved:</strong>
                        <?= e((string)$reservation['quantity']) ?>
                    </p>

                    <p>
                        <strong>Reservation Date:</strong>
                        <?= e(date('M j, Y g:i A', strtotime($reservation['reserved_at']))) ?>
                    </p>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

        <p><a href="index.php">Back to Events</a></p>

    </section>

</main>

</body>
</html>
