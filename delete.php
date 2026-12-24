<?php
declare(strict_types=1);

require __DIR__ . "/includes/functions.php";
require __DIR__ . "/includes/storage.php";

// Allow POST requests only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    header("Allow: POST");
    exit("405 Method Not Allowed: use the Delete button on the events page.");
}

// Get and validate event ID
$id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);

$events = loadEvents();
$event = $id === false ? null : findEvent($events, $id);

// Check if event exists
if ($event === null) {
    redirect("events.php?msg=notfound");
}

// Remove poster file as well, if there is one. basename() blocks path tricks.
if (!empty($event["poster"])) {
    $file = __DIR__ . "/uploads/" . basename((string) $event["poster"]);
    if (is_file($file)) {
        unlink($file);
    }
}

// Remove event from array
$events = array_filter(
    $events,
    fn (array $ev) => $ev["id"] !== $id
);

saveEvents($events);
redirect("events.php?msg=deleted");
