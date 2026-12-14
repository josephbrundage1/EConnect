
<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

// Make sure the user is logged in.
requireLogin();

// Only accept POST requests.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Get submitted information.
$eventId = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
$quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

// validate info
if (!$eventId || !$quantity || $quantity < 1) {
    setFlash('Please enter a valid ticket quantity.');
    header('Location: index.php');
    exit;
}

// Get the currently logged-in user's ID.
$user = currentUser();
$userId = $user['id'];

$conn = connectDB();

try {

    // Start a database transaction.
    $conn->beginTransaction();

    // Find the event and check available tickets.
    $stmt = $conn->prepare(
        "SELECT available_tickets
         FROM events
         WHERE event_id = ?
         FOR UPDATE"
    );

    $stmt->execute([$eventId]);
    $event = $stmt->fetch();

    // Make sure the event exists.
    if (!$event) {
        throw new Exception('Event not found.');
    }

    // Check ticket availability.
    if ($quantity > $event['available_tickets']) {
        throw new Exception('Not enough tickets are available.');
    }

    // Save the reservation.
    $stmt = $conn->prepare(
        "INSERT INTO reservations
         (user_id, event_id, quantity)
         VALUES (?, ?, ?)"
    );

    $stmt->execute([$userId, $eventId, $quantity]);

    // Reduce the available ticket count.
    $stmt = $conn->prepare(
        "UPDATE events
         SET available_tickets = available_tickets - ?
         WHERE event_id = ?"
    );

    $stmt->execute([$quantity, $eventId]);

    // Save all database changes.
    $conn->commit();

    setFlash('Your tickets have been reserved successfully!');

    header('Location: my-reservations.php');
    exit;

} catch (Exception $error) {

    // Undo database changes if something goes wrong.
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    setFlash($error->getMessage());

    header('Location: event.php?id=' . $eventId);
    exit;
}
