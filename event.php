<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

$conn = connectDB();
$eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$message = getFlash();

if (!$eventId || $eventId < 1) {
    header('Location: index.php');
    exit;
}

// Prepared statements keep user-supplied values separate from SQL.
$stmt = $conn->prepare("SELECT * FROM events WHERE event_id = ?");
$stmt->execute([$eventId]);
$event = $stmt->fetch();

if (!$event) {
    http_response_code(404);
    $pageError = 'The event could not be found.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Details - EConnect</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<main class="container">
    <p><a href="index.php">&larr; Back to events</a></p>

    <?php if (!$event): ?>
        <section class="panel"><h1>Event Not Found</h1><p><?= e($pageError) ?></p></section>
    <?php else: ?>
        <section class="panel">
            <?php if ($message): ?>
                <p class="notice"><?= e($message) ?></p>
            <?php endif; ?>
            <p class="event-date"><?= e(date('M j, Y g:i A', strtotime($event['event_date']))) ?></p>
            <h1><?= e($event['event_name']) ?></h1>
            <p><strong>Venue:</strong> <?= e($event['venue']) ?></p>
            <p><strong>Genre:</strong> <?= e($event['genre']) ?></p>
            <p><strong>Price per ticket:</strong> $<?= e(number_format((float)$event['ticket_price'], 2)) ?></p>
            <p><strong>Available tickets:</strong> <?= e((string)$event['available_tickets']) ?></p>
            <p><?= nl2br(e($event['description'])) ?></p>

            <!-- Reservation form for logged-in users 
             Checks for logged in users
             Displays Ticket Reservation Form
             prevents selection of more tickets than available
             sends reservation request to reserve.php-->

            <?php if (isLoggedIn()): ?>
                <?php if ((int)$event['available_tickets'] > 0): ?>
                    <h2>Reserve Tickets</h2>
                    <form action="reserve.php" method="post">
                        <input type="hidden" name="event_id" value="<?= e((string)$event['event_id']) ?>">
                        <label for="quantity">Number of Tickets:</label>
                        <input type="number" id="quantity" name="quantity" min="1" max="<?= e((string)$event['available_tickets']) ?>" value="1" required>
                        <button type="submit">Reserve</button>
                    </form>
                <?php else: ?>
                    <p class="notice">Sorry, this event is sold out.</p>
                <?php endif; ?>
            <?php else: ?>
                <p class="notice">Please <a href="login.php">log in</a> to reserve tickets.</p>
            <?php endif; ?>

        <!-- TODO: Add event reviews here.
             Display reviews for this event and provide a form for authenticated users
             to submit a rating, written review, and optional image upload. -->
    <?php endif; ?>
</main>
</body>
</html>
