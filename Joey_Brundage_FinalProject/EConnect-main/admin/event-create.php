
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireRole('admin');

$conn = connectDB();
$errors = [];

$eventName = '';
$eventDate = '';
$venue = '';
$genre = '';
$description = '';
$ticketPrice = '';
$ticketCapacity = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eventName = trim($_POST['event_name'] ?? '');
    $eventDate = trim($_POST['event_date'] ?? '');
    $venue = trim($_POST['venue'] ?? '');
    $genre = trim($_POST['genre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $ticketPrice = trim($_POST['ticket_price'] ?? '');
    $ticketCapacity = trim($_POST['ticket_capacity'] ?? '');

    $dateObject = DateTime::createFromFormat('!Y-m-d\TH:i', $eventDate);
    $dateErrors = DateTime::getLastErrors();

    if ($eventName === '' || $venue === '' || $genre === '' || $description === '') {
        $errors[] = 'All event information is required.';
    }

    if (!$dateObject || ($dateErrors && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0))) {
        $errors[] = 'Enter a valid event date and time.';
    }

    if (!is_numeric($ticketPrice) || (float)$ticketPrice < 0) {
        $errors[] = 'Enter a valid ticket price.';
    }

    if (filter_var($ticketCapacity, FILTER_VALIDATE_INT) === false || (int)$ticketCapacity < 1) {
        $errors[] = 'Ticket capacity must be at least 1.';
    }

    if (empty($errors)) {
        $stmt = $conn->prepare(
            "INSERT INTO events
            (event_name, event_date, venue, genre, description, ticket_price, ticket_capacity, available_tickets)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $capacity = (int)$ticketCapacity;

        $stmt->execute([
            $eventName,
            $dateObject->format('Y-m-d H:i:s'),
            $venue,
            $genre,
            $description,
            $ticketPrice,
            $capacity,
            $capacity
        ]);

        setFlash('Event created successfully.');
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Event - EConnect</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
<main class="container">
    <section class="panel">
        <h1>Create Event</h1>

        <?php foreach ($errors as $error): ?>
            <p class="notice"><?= e($error) ?></p>
        <?php endforeach; ?>

        <form method="POST">
            <label for="event_name">Event Name</label>
            <input type="text" id="event_name" name="event_name" maxlength="150" value="<?= e($eventName) ?>" required>

            <label for="event_date">Date and Time</label>
            <input type="datetime-local" id="event_date" name="event_date" value="<?= e($eventDate) ?>" required>

            <label for="venue">Venue</label>
            <input type="text" id="venue" name="venue" maxlength="150" value="<?= e($venue) ?>" required>

            <label for="genre">Genre</label>
            <input type="text" id="genre" name="genre" maxlength="80" value="<?= e($genre) ?>" required>

            <label for="description">Description</label>
            <textarea id="description" name="description" required><?= e($description) ?></textarea>

            <label for="ticket_price">Ticket Price</label>
            <input type="number" id="ticket_price" name="ticket_price" min="0" step="0.01" value="<?= e($ticketPrice) ?>" required>

            <label for="ticket_capacity">Ticket Capacity</label>
            <input type="number" id="ticket_capacity" name="ticket_capacity" min="1" step="1" value="<?= e($ticketCapacity) ?>" required>

            <button type="submit">Create Event</button>
        </form>

        <p><a href="index.php">Back to Admin</a></p>
    </section>
</main>
</body>
</html>
