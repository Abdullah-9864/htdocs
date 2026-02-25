<?php
require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$filename = "events.txt";

if (!file_exists($filename)) {
    exit;
}

$lines = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$updatedLines = [];

$now = strtotime(date("Y-m-d H:i"));

foreach ($lines as $line) {
    $parts = explode("|", $line);

    if (count($parts) !== 7) {
        $updatedLines[] = $line;
        continue;
    }

    list($category, $subcategory, $title, $send_at, $reminder, $email, $status) = $parts;

    if ($status === "sent") {
        $updatedLines[] = $line;
        continue;
    }

    $eventTimestamp = strtotime($send_at);

    if ($now >= $eventTimestamp) {

        $mail = new PHPMailer(true);

        try {
            // SMTP SETTINGS
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'abdullahshahid9864@gmail.com';
            $mail->Password   = 'nhwo lnse mojc xqmw ';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // EMAIL HEADERS
            $mail->setFrom('abdullahshahid9864@gmail.com', 'Event Reminder');
            $mail->addAddress($email);

            // CONTENT
            $mail->isHTML(false);
            $mail->Subject = "Event Reminder: $title";
            $mail->Body    = "This is a reminder for your event:\n\n$title\nScheduled at: $send_at";

            $mail->send();

            // mark as sent ONLY if email succeeded
            $status = "sent";

        } catch (Exception $e) {
            // email failed → do NOT mark sent
            error_log("Mail error: " . $mail->ErrorInfo);
        }
    }

    $updatedLines[] = implode("|", [
        $category,
        $subcategory,
        $title,
        $send_at,
        $reminder,
        $email,
        $status
    ]);
}

file_put_contents($filename, implode(PHP_EOL, $updatedLines) . PHP_EOL);
