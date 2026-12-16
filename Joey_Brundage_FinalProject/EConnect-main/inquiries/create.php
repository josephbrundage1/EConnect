<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

$conn = connectDB();
$user = currentUser();
$errors = [];
$name = $user['name'] ?? '';
$email = $user['email'] ?? '';
$subject = '';
$messageText = '';
$eventId = '';

$events = $conn->query("SELECT event_id, event_name FROM events ORDER BY event_date ASC")->fetchAll();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $messageText = trim($_POST['message'] ?? '');
    $eventId = trim($_POST['event_id'] ?? '');

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $errors[] = 'Your session expired. Please submit the form again.';
    }
    if ($name === '' || strlen($name) > 150) {
        $errors[] = 'Enter your name (150 characters or fewer).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $errors[] = 'Enter a valid email address.';
    }
    if ($subject === '' || strlen($subject) > 200) {
        $errors[] = 'Enter a subject (200 characters or fewer).';
    }
    if ($messageText === '' || strlen($messageText) > 10000) {
        $errors[] = 'Enter a message (10,000 characters or fewer).';
    }

    $selectedEventId = null;
    if ($eventId !== '') {
        if (filter_var($eventId, FILTER_VALIDATE_INT) === false || (int)$eventId < 1) {
            $errors[] = 'Select a valid event.';
        } else {
            $eventCheck = $conn->prepare("SELECT event_id FROM events WHERE event_id = ?");
            $eventCheck->execute([(int)$eventId]);
            if (!$eventCheck->fetch()) {
                $errors[] = 'The selected event could not be found.';
            } else {
                $selectedEventId = (int)$eventId;
            }
        }
    }

    if (!$errors) {
        $stmt = $conn->prepare(
            "INSERT INTO inquiries (user_id, event_id, name, email, subject, message, status)
             VALUES (?, ?, ?, ?, ?, ?, 'Open')"
        );
        $stmt->execute([$user['id'] ?? null, $selectedEventId, $name, $email, $subject, $messageText]);
        setFlash('Your inquiry has been submitted.');
        header('Location: create.php');
        exit;
    }
}
$notice = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact EConnect</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
<main class="container">
    <section class="panel">
        <h1>Contact / Booking Inquiry</h1>
        <?php if ($notice): ?><p class="notice"><?= e($notice) ?></p><?php endif; ?>
        <?php foreach ($errors as $error): ?><p class="notice"><?= e($error) ?></p><?php endforeach; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

            <label for="name">Name</label>
            <input type="text" id="name" name="name" maxlength="150" value="<?= e($name) ?>" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="150" value="<?= e($email) ?>" required>

            <label for="event_id">Related Event (Optional)</label>
            <select id="event_id" name="event_id">
                <option value="">No specific event</option>
                <?php foreach ($events as $event): ?>
                    <option value="<?= e((string)$event['event_id']) ?>" <?= (string)$eventId === (string)$event['event_id'] ? 'selected' : '' ?>><?= e($event['event_name']) ?></option>
                <?php endforeach; ?>
            </select>

            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject" maxlength="200" value="<?= e($subject) ?>" required>

            <label for="message">Message</label>
            <textarea id="message" name="message" rows="6" maxlength="10000" required><?= e($messageText) ?></textarea>

            <button type="submit">Submit Inquiry</button>
        </form>
        <p><a href="../index.php">Back to events</a></p>
    </section>
</main>
</body>
</html>
