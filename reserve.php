<?php
require_once __DIR__ . '/includes/functions.php';

// TODO: Process the ticket reservation POST request.
// 1. Require a logged-in user.
// 2. Validate event_id and quantity (quantity must be a positive integer).
// 3. Begin a PDO transaction.
// 4. Read/check available_tickets for the selected event.
// 5. If enough tickets remain, insert a reservation and reduce availability.
// 6. Commit the transaction; otherwise roll it back and show an error.
// 7. Redirect to the user's reservation list or event detail page.

// This placeholder prevents an unfinished endpoint from appearing successful.
header('Location: index.php');
exit;
