
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireRole('admin');

$conn = connectDB();
$errors = [];

$eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eventId = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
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

$eventName = $event['event_name'];
$eventDate = date('Y-m-d\TH:i', strtotime($event['event_date']));
$venue = $event['venue'];
$genre = $event['genre'];
$description = $event['description'];
$ticketPrice = $event['ticket_price'];
$ticketCapacity = $event['ticket_capacity'];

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
        try {
            $conn->beginTransaction();

            $lock = $conn->prepare("SELECT event_id FROM events WHERE event_id = ? FOR UPDATE");
            $lock->execute([$eventId]);

            if (!$lock->fetch()) {
                throw new RuntimeException('Event not found.');
            }

            $reservationStmt = $conn->prepare(
                "SELECT COALESCE(SUM(quantity), 0) AS reserved
                 FROM reservations
                 WHERE event_id = ?"
            );
            $reservationStmt->execute([$eventId]);
            $reserved = (int)$reservationStmt->fetch()['reserved'];

            $capacity = (int)$ticketCapacity;

            if ($capacity < $reserved) {
                throw new RuntimeException('Capacity cannot be lower than the number of reserved tickets (' . $reserved . ').');
            }

            $update = $conn->prepare(
                "UPDATE events
                 SET event_name = ?, event_date = ?, venue = ?, genre = ?,
                     description = ?, ticket_price = ?, ticket_capacity = ?,
                     available_tickets = ?
                 WHERE event_id = ?"
            );

            $update->execute([
                $eventName,
                $dateObject->format('Y-m-d H:i:s'),
                $venue,
                $genre,
                $description,
                $ticketPrice,
                $capacity,
                $capacity - $reserved,
                $eventId
            ]);

            $conn->commit();

            setFlash('Event updated successfully.');
            header('Location: index.php');
            exit;
        } catch (Throwable $error) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            $errors[] = $error->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event - EConnect</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
<main class="container">
    <section class="panel">
        <h1>Edit Event</h1>

        <?php foreach ($errors as $error): ?>
            <p class="notice"><?= e($error) ?></p>
        <?php endforeach; ?>

        <form method="POST">
            <input type="hidden" name="event_id" value="<?= e((string)$eventId) ?>">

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
            <input type="number" id="ticket_price" name="ticket_price" min="0" step="0.01" value="<?= e((string)$ticketPrice) ?>" required>

            <label for="ticket_capacity">Ticket Capacity</label>
            <input type="number" id="ticket_capacity" name="ticket_capacity" min="1" step="1" value="<?= e((string)$ticketCapacity) ?>" required>

            <button type="submit">Save Changes</button>
        </form>

        <p><a href="index.php">Back to Admin</a></p>
    </section>
</main>
</body>
</html>
