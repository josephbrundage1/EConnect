
<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

$conn = connectDB();

$stmt = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
$events = $stmt->fetchAll();

$user = currentUser();
$message = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EConnect - Events</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<main class="container">
    <header class="site-header">
        <div>
            <h1>EConnect</h1>
            <p>Find events. Reserve your place.</p>
        </div>
        <nav>
            <?php if ($user): ?>
                <span>Welcome, <?= e($user['name']) ?></span>
                <a href="my-reservations.php">My Reservations</a>
                <a href="inquiries/create.php">Contact / Inquiry</a>
                <?php if ($user['role'] === 'admin'): ?>
                    <a href="admin/index.php">Admin Portal</a>
                <?php endif; ?>
                <form method="POST" action="logout.php" style="display:inline;">
                    <button type="submit">Logout</button>
                </form>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Create Account</a>
                <a href="inquiries/create.php">Contact / Inquiry</a>
            <?php endif; ?>
        </nav>
    </header>

    <?php if ($message): ?>
        <p class="notice"><?= e($message) ?></p>
    <?php endif; ?>

    <section class="intro">
        <h2>Upcoming Events</h2>
        <p>Browse upcoming events and select one to view more information.</p>
    </section>

    <?php if (count($events) === 0): ?>
        <section class="panel">
            <p>No events have been added yet. Import the database/setup.sql file to load sample events.</p>
        </section>
    <?php else: ?>
        <section class="event-grid">
            <?php foreach ($events as $event): ?>
                <article class="event-card">
                    <p class="event-date"><?= e(date('M j, Y g:i A', strtotime($event['event_date']))) ?></p>
                    <h3><?= e($event['event_name']) ?></h3>
                    <p><?= e($event['venue']) ?></p>
                    <p><?= e($event['genre']) ?></p>
                    <p class="price">$<?= e(number_format((float)$event['ticket_price'], 2)) ?></p>
                    <p><?= e((string)$event['available_tickets']) ?> tickets available</p>
                    <a class="button" href="event.php?id=<?= e((string)$event['event_id']) ?>">View Event</a>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

    <footer>
        <p>&copy; <?= date('Y') ?> EConnect</p>
    </footer>
</main>
</body>
</html>
