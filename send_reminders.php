<?php
/**
 * send_reminders.php
 * -------------------------------------------------------
 * Daily reminder script — run via Windows Task Scheduler.
 * Uses Composer's PHPMailer instance behind the scenes.
 *
 * Usage (Command Prompt / Task Scheduler):
 *   "D:\xampp\php\php.exe" "d:\xampp\htdocs\EventMaster\send_reminders.php"
 */

// ── Bootstrap ────────────────────────────────────────────
$projectRoot = __DIR__;
require_once $projectRoot . '/db.php';
require_once $projectRoot . '/mailer.php';

// ── Helpers ──────────────────────────────────────────────
function logLine($msg) {
    $ts = date('[Y-m-d H:i:s]');
    echo "$ts $msg\n";
}

// ── Main ─────────────────────────────────────────────────
logLine("=== Event Reminder Script Started ===");

// 1. Find events happening tomorrow
$tomorrow = date('Y-m-d', strtotime('+1 day'));
logLine("Checking for events on: $tomorrow");

$eventStmt = $conn->prepare("
    SELECT id, title, event_date
    FROM events
    WHERE event_date = ?
");
$eventStmt->bind_param("s", $tomorrow);
$eventStmt->execute();
$events = $eventStmt->get_result();

if ($events->num_rows === 0) {
    logLine("No events found for tomorrow. Nothing to do.");
    exit(0);
}

logLine("Found {$events->num_rows} event(s) for tomorrow.");

// 2. Process each event
while ($event = $events->fetch_assoc()) {
    $eventId    = $event['id'];
    $eventTitle = $event['title'];
    $eventDate  = $event['event_date'];

    logLine("Processing event: \"$eventTitle\" (ID: $eventId)");

    // 3. Find registered participants
    $partStmt = $conn->prepare("
        SELECT users.id AS user_id, users.full_name, users.email
        FROM registrations
        JOIN users ON registrations.user_id = users.id
        WHERE registrations.event_id = ?
    ");
    $partStmt->bind_param("i", $eventId);
    $partStmt->execute();
    $participants = $partStmt->get_result();

    if ($participants->num_rows === 0) {
        logLine("  → No registered participants for this event. Skipping.");
        continue;
    }

    while ($participant = $participants->fetch_assoc()) {
        $userId    = $participant['user_id'];
        $userName  = $participant['full_name'];
        $userEmail = $participant['email'];

        // 4. Check if already reminded today (deduplication)
        $checkStmt = $conn->prepare("
            SELECT id FROM reminder_logs
            WHERE user_id = ?
              AND event_id = ?
              AND sent_date = CURDATE()
        ");
        $checkStmt->bind_param("ii", $userId, $eventId);
        $checkStmt->execute();
        $already = $checkStmt->get_result();

        if ($already->num_rows > 0) {
            logLine("  → Skipped (already sent today): $userName <$userEmail>");
            continue;
        }

        // 5. Send the email via PHPMailer
        try {
            sendReminderEmail($userEmail, $userName, $eventTitle, $eventDate);

            // 6. Log success to DB
            $logStmt = $conn->prepare("
                INSERT INTO reminder_logs (user_id, event_id) VALUES (?, ?)
            ");
            $logStmt->bind_param("ii", $userId, $eventId);
            $logStmt->execute();

            logLine("  ✓ Sent reminder to: $userName <$userEmail>");

        } catch (Exception $e) {
            logLine("  ✗ FAILED for $userName <$userEmail>: " . $e->getMessage());
        }
    }
}

logLine("=== Reminder Script Finished ===");
exit(0);
