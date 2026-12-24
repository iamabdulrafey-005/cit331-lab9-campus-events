
<?php
declare(strict_types=1);

require __DIR__ . "/includes/storage.php";

$events = loadEvents();

// Sort events by date
usort(
    $events,
    fn (array $a, array $b) => $a["date"] <=> $b["date"]
);

// Tell browser to download CSV
header("Content-Type: text/csv; charset=utf-8");

header(
    'Content-Disposition: attachment; filename="events-' .
    date("Y-m-d") . '.csv"'
);

// Open output stream
$out = fopen("php://output", "w");

// UTF-8 support for Excel
fwrite($out, "\xEF\xBB\xBF");

// CSV headings
fputcsv($out, [
    "ID",
    "Title",
    "Category",
    "Date",
    "Place",
    "Seats",
    "Email"
]);

// Add every event to CSV
foreach ($events as $ev) {
    fputcsv($out, [
        $ev["id"],
        $ev["title"],
        $ev["category"],
        $ev["date"],
        $ev["place"],
        $ev["seats"],
        $ev["email"]
    ]);
}

fclose($out);
