
<?php
// Load required files
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

// Connect to database
$conn = connectDB();

// Get event information
$eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$message = getFlash();

if (!$eventId || $eventId < 1) {
    header('Location: index.php');
    exit;
}

// Find selected event
$stmt = $conn->prepare("SELECT * FROM events WHERE event_id = ?");
$stmt->execute([$eventId]);
$event = $stmt->fetch();

if (!$event) {
    http_response_code(404);
    $pageError = 'The event could not be found.';
} else {

    // Retrieve event reviews
    $stmt = $conn->prepare(
        "SELECT reviews.*, users.user_name
         FROM reviews
         JOIN users ON reviews.user_id = users.user_id
         WHERE reviews.event_id = ?
         ORDER BY reviews.created_at DESC"
    );

    $stmt->execute([$eventId]);
    $reviews = $stmt->fetchAll();

    // Check review eligibility
    $canReview = false;

    if (isLoggedIn() && strtotime($event['event_date']) < time()) {

        // Check user reservation
        $stmt = $conn->prepare(
            "SELECT COUNT(*) FROM reservations
             WHERE user_id = ? AND event_id = ?"
        );

        $stmt->execute([currentUser()['id'], $eventId]);
        $hasReservation = $stmt->fetchColumn();

        // Check existing review
        $stmt = $conn->prepare(
            "SELECT COUNT(*) FROM reviews
             WHERE user_id = ? AND event_id = ?"
        );

        $stmt->execute([currentUser()['id'], $eventId]);
        $hasReview = $stmt->fetchColumn();

        $canReview = $hasReservation && !$hasReview;
    }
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

        <section class="panel">
            <h1>Event Not Found</h1>
            <p><?= e($pageError) ?></p>
        </section>

    <?php else: ?>

        <!-- Display event information -->
        <section class="panel">

            <?php if ($message): ?>
                <p class="notice"><?= e($message) ?></p>
            <?php endif; ?>

            <p class="event-date">
                <?= e(date('M j, Y g:i A', strtotime($event['event_date']))) ?>
            </p>

            <h1><?= e($event['event_name']) ?></h1>

            <p><strong>Venue:</strong> <?= e($event['venue']) ?></p>
            <p><strong>Genre:</strong> <?= e($event['genre']) ?></p>

            <p>
                <strong>Price per ticket:</strong>
                $<?= e(number_format((float)$event['ticket_price'], 2)) ?>
            </p>

            <p>
                <strong>Available tickets:</strong>
                <?= e((string)$event['available_tickets']) ?>
            </p>

            <p><?= nl2br(e($event['description'])) ?></p>

            <!-- Reservation form -->
            <?php if (isLoggedIn()): ?>

                <?php if ((int)$event['available_tickets'] > 0): ?>

                    <h2>Reserve Tickets</h2>

                    <form action="reserve.php" method="post">

                        <input
                            type="hidden"
                            name="event_id"
                            value="<?= e((string)$event['event_id']) ?>"
                        >

                        <label for="quantity">Number of Tickets:</label>

                        <input
                            type="number"
                            id="quantity"
                            name="quantity"
                            min="1"
                            max="<?= e((string)$event['available_tickets']) ?>"
                            value="1"
                            required
                        >

                        <button type="submit">Reserve</button>

                    </form>

                <?php else: ?>

                    <p class="notice">Sorry, this event is sold out.</p>

                <?php endif; ?>

            <?php else: ?>

                <p class="notice">
                    Please <a href="login.php">log in</a> to reserve tickets.
                </p>

            <?php endif; ?>

        </section>

        <!-- Display event reviews -->
        <section class="panel">

            <h2>Event Reviews</h2>

            <?php if (empty($reviews)): ?>

                <p>No reviews have been submitted yet.</p>

            <?php else: ?>

                <!-- Display each review -->
                <?php foreach ($reviews as $review): ?>

                    <article class="review">

                        <h3><?= e($review['user_name']) ?></h3>

                        <!-- Display star rating -->
                        <p>
                            <strong>Rating:</strong>
                            <?= str_repeat('★', (int)$review['rating']) ?>
                            <?= str_repeat('☆', 5 - (int)$review['rating']) ?>
                        </p>

                        <p><?= nl2br(e($review['review_text'])) ?></p>

                        <!-- Display uploaded image -->
                        <?php if (!empty($review['image_path'])): ?>

                            <img
                                src="<?= e($review['image_path']) ?>"
                                alt="Review image"
                                style="max-width: 300px; height: auto;"
                            >

                        <?php endif; ?>

                        <p>
                            <small>
                                <?= e(date(
                                    'M j, Y',
                                    strtotime($review['created_at'])
                                )) ?>
                            </small>
                        </p>

                    </article>

                    <hr>

                <?php endforeach; ?>

            <?php endif; ?>

            <!-- Allow eligible users to review -->
            <?php if ($canReview): ?>

                <a href="reviews/create.php?event_id=<?= e($eventId) ?>">
                    Write a Review
                </a>

            <?php elseif (isLoggedIn() && strtotime($event['event_date']) < time()): ?>

                <p>
                    You must have a reservation and cannot have already reviewed this event.
                </p>

            <?php endif; ?>

        </section>

    <?php endif; ?>

</main>
</body>
</html>
