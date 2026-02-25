<?php
// 1. Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request");
}

// 2. Collect & sanitize input
$category    = trim($_POST["category"] ?? "");
$subcategory = trim($_POST["subcategory"] ?? "");
$title       = trim($_POST["title"] ?? "");
$date        = trim($_POST["date"] ?? "");      // YYYY-MM-DD
$time        = trim($_POST["time"] ?? "");      // HH:MM
$email       = trim($_POST["email"] ?? "");
$reminder    = trim($_POST["reminder"] ?? "0"); // optional

// 3. Basic validation
if (
    $category === "" ||
    $subcategory === "" ||
    $title === "" ||
    $date === "" ||
    $time === "" ||
    $email === ""
) {
    die("All fields are required.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email address.");
}

if (!is_numeric($reminder) || $reminder < 0) {
    die("Invalid reminder value.");
}

// 4. Combine date + time → exact datetime
$send_at = $date . ' ' . $time . ':00'; // YYYY-MM-DD HH:MM:SS

// 5. Prepare data for storage
$status = "pending";

$line = implode("|", [
    $category,
    $subcategory,
    str_replace("|", "/", $title), // avoid breaking format
    $send_at,
    $reminder,
    $email,
    $status
]);

$line .= PHP_EOL;

// 6. Save to file
$file = fopen("events.txt", "a");
if (!$file) {
    die("Unable to save event.");
}
fwrite($file, $line);
fclose($file);

// 7. Response
echo "Event saved successfully. Email scheduled for: " . $send_at;
