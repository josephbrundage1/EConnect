
<?php
// Load required files
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

// Require login
requireLogin();

// Connect to database
$conn = connectDB();
$user = currentUser();

// Get event ID
$eventId = filter_input(INPUT_GET, 'event_id', FILTER_VALIDATE_INT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eventId = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
}

if (!$eventId || $eventId < 1) {
    header('Location: ../index.php');
    exit;
}

// Find selected event
$stmt = $conn->prepare("SELECT * FROM events WHERE event_id = ?");
$stmt->execute([$eventId]);
$event = $stmt->fetch();

if (!$event) {
    exit('Event not found.');
}

// Check event date
if (strtotime($event['event_date']) >= time()) {
    exit('Reviews can only be submitted after an event.');
}

// Check reservation
$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM reservations
     WHERE user_id = ? AND event_id = ?"
);
$stmt->execute([$user['id'], $eventId]);

if (!$stmt->fetchColumn()) {
    exit('You must reserve tickets before reviewing this event.');
}

// Check existing review
$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM reviews
     WHERE user_id = ? AND event_id = ?"
);
$stmt->execute([$user['id'], $eventId]);

if ($stmt->fetchColumn()) {
    exit('You have already reviewed this event.');
}

// Set form values
$values = [
    'rating' => '',
    'description' => ''
];

$errors = [];

// Validate submitted information
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $values['rating'] = trim($_POST['rating'] ?? '');
    $values['description'] = trim($_POST['description'] ?? '');

    // Validate rating
    if (!filter_var($values['rating'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 5]
    ])) {
        $errors[] = 'Rating must be between 1 and 5.';
    }

    // Validate description
    if (strlen($values['description']) < 10) {
        $errors[] = 'Description must contain at least 10 characters.';
    }

    // Validate image upload
    $attachment = $_FILES['attachment'] ?? [];
    $imagePath = null;

    if (!empty($attachment['name'])) {

        if ($attachment['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Image upload failed.';
        } elseif ($attachment['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Image must be smaller than 5 MB.';
        } else {

            // Check image type
            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            $fileInfo = new finfo(FILEINFO_MIME_TYPE);
            $fileType = $fileInfo->file($attachment['tmp_name']);

            if (
                !isset($allowedTypes[$fileType]) ||
                getimagesize($attachment['tmp_name']) === false
            ) {
                $errors[] = 'Only JPG, PNG, and WEBP images are allowed.';
            }
        }
    }

    // Save uploaded image
    if (empty($errors) && !empty($attachment['name'])) {

        $uploadDirectory = __DIR__ . '/uploads/';

        if (
            !is_dir($uploadDirectory) &&
            !mkdir($uploadDirectory, 0755, true)
        ) {
            $errors[] = 'Unable to create upload directory.';
        } else {

            $fileName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$fileType];

            if (move_uploaded_file(
                $attachment['tmp_name'],
                $uploadDirectory . $fileName
            )) {
                $imagePath = 'reviews/uploads/' . $fileName;
            } else {
                $errors[] = 'Unable to save uploaded image.';
            }
        }
    }

    // Save review
    if (empty($errors)) {

        try {
            $stmt = $conn->prepare(
                "INSERT INTO reviews
                (user_id, event_id, rating, review_text, image_path)
                VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->execute([
                $user['id'],
                $eventId,
                (int)$values['rating'],
                $values['description'],
                $imagePath
            ]);

            // Redirect after submission
            setFlash('Your review was submitted successfully.');
            header('Location: ../event.php?id=' . $eventId);
            exit;

        } catch (PDOException $error) {

            // Remove unused image
            if ($imagePath !== null) {
                $savedImage = __DIR__ . '/uploads/' . basename($imagePath);

                if (file_exists($savedImage)) {
                    unlink($savedImage);
                }
            }

            $errors[] = 'Unable to save your review.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Write a Review - EConnect</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>
<main class="container">
<section class="panel">

    <h1>Write an Event Review</h1>
    <h2><?= e($event['event_name']) ?></h2>

    <!-- Display errors -->
    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <strong>Please correct the following:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Review submission form -->
    <form method="POST" action="create.php" enctype="multipart/form-data">

        <input type="hidden" name="event_id" value="<?= e($eventId) ?>">

        <label for="rating">Rating</label>
        <select id="rating" name="rating" required>
            <option value="">Select a rating</option>

            <?php for ($i = 1; $i <= 5; $i++): ?>
                <option value="<?= $i ?>"
                    <?= $values['rating'] == $i ? 'selected' : '' ?>>
                    <?= $i ?> Star<?= $i > 1 ? 's' : '' ?>
                </option>
            <?php endfor; ?>

        </select>

        <label for="description">Description</label>
        <textarea
            id="description"
            name="description"
            rows="7"
            required
        ><?= e($values['description']) ?></textarea>

        <label for="attachment">Optional Image</label>
        <input
            type="file"
            id="attachment"
            name="attachment"
            accept="image/jpeg,image/png,image/webp"
        >

        <button type="submit">Submit Review</button>

    </form>

    <a href="../event.php?id=<?= e($eventId) ?>">Back to Event</a>

</section>
</main>
</body>
</html>
