<?php
session_start();
require_once 'db.php';
require_once 'mailer.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

$message = "";

/* ==========================
   CREATE EVENT
========================== */
if(isset($_POST['create_event'])){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $location = $_POST['location'];

    if ($event_date < date('Y-m-d')) {
        $message = "Event date cannot be in the past. Please select a valid upcoming date.";
    } else {
        $stmt = $conn->prepare("INSERT INTO events (title, description, event_date, location) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss",$title,$description,$event_date,$location);
        $stmt->execute();

        $message = "Event created successfully.";
    }
}


/* ==========================
   DELETE EVENT
========================== */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM events WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();

    header("Location: admin.php");
}


/* ==========================
   UPDATE EVENT
========================== */
if(isset($_POST['update_event'])){
    $id = $_POST['event_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $location = $_POST['location'];

    if ($event_date < date('Y-m-d')) {
        $message = "Event date cannot be in the past. Please select a valid upcoming date.";
    } else {
        $stmt = $conn->prepare("UPDATE events SET title=?, description=?, event_date=?, location=? WHERE id=?");
        $stmt->bind_param("ssssi",$title,$description,$event_date,$location,$id);
        $stmt->execute();

        $message = "Event updated successfully.";
    }
}


/* ==========================
   SEND REMINDERS (manual trigger)
========================== */
$reminderResults = [];
if (isset($_POST['send_reminders'])) {
    $tomorrow = date('Y-m-d', strtotime('+1 day'));
    $evStmt = $conn->prepare("SELECT id, title, event_date FROM events WHERE event_date = ?");
    $evStmt->bind_param("s", $tomorrow);
    $evStmt->execute();
    $remEvents = $evStmt->get_result();

    if ($remEvents->num_rows === 0) {
        $reminderResults[] = "No events scheduled for tomorrow ($tomorrow).";
    } else {
        while ($ev = $remEvents->fetch_assoc()) {
            $pStmt = $conn->prepare("
                SELECT users.id AS user_id, users.full_name, users.email
                FROM registrations JOIN users ON registrations.user_id = users.id
                WHERE registrations.event_id = ?");
            $pStmt->bind_param("i", $ev['id']);
            $pStmt->execute();
            $parts = $pStmt->get_result();
            while ($p = $parts->fetch_assoc()) {
                $chk = $conn->prepare("SELECT id FROM reminder_logs WHERE user_id=? AND event_id=? AND sent_date=CURDATE()");
                $chk->bind_param("ii", $p['user_id'], $ev['id']);
                $chk->execute();
                if ($chk->get_result()->num_rows > 0) {
                    $reminderResults[] = "⏭ Skipped (already sent today): {$p['full_name']} &lt;{$p['email']}&gt; &mdash; {$ev['title']}";
                    continue;
                }
                try {
                    sendReminderEmail($p['email'], $p['full_name'], $ev['title'], $ev['event_date']);
                    $ins = $conn->prepare("INSERT INTO reminder_logs (user_id, event_id) VALUES (?, ?)");
                    $ins->bind_param("ii", $p['user_id'], $ev['id']);
                    $ins->execute();
                    $reminderResults[] = "✅ Sent to: {$p['full_name']} &lt;{$p['email']}&gt; &mdash; {$ev['title']}";
                } catch (\Exception $e) {
                    $reminderResults[] = "❌ Failed for {$p['full_name']}: " . htmlspecialchars($e->getMessage());
                }
            }
        }
    }
    $message = "Reminder run complete. See results below.";
}


/* ==========================
   FETCH EVENTS
========================== */
$events = $conn->query("SELECT * FROM events ORDER BY event_date ASC");


/* ==========================
   FETCH EVENT FOR EDIT
========================== */
$editEvent = null;

if(isset($_GET['edit'])){
    $id = $_GET['edit'];

    $stmt = $conn->prepare("SELECT * FROM events WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();

    $editEvent = $stmt->get_result()->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard | MUST-EMS</title>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="a-style.css">

</head>

<body>

<?php include 'header.php'; ?>


<main class="admin-container">

<h1>Admin Dashboard</h1>

<?php if($message!=""){ ?>
<p class="success-msg"><?php echo $message; ?></p>
<?php } ?>


<!-- =====================
CREATE / EDIT EVENT FORM
===================== -->

<h2><?php echo $editEvent ? "Edit Event" : "Create New Event"; ?></h2>

<form method="POST" class="event-form">

<?php if($editEvent){ ?>
<input type="hidden" name="event_id" value="<?php echo $editEvent['id']; ?>">
<?php } ?>

<input type="text" name="title"
value="<?php echo $editEvent['title'] ?? ''; ?>"
placeholder="Event Title" required>

<textarea name="description"
placeholder="Event Description"><?php echo $editEvent['description'] ?? ''; ?></textarea>

<input type="date" name="event_date"
value="<?php echo $editEvent['event_date'] ?? ''; ?>"
min="<?php echo date('Y-m-d'); ?>" required>

<input type="text" name="location"
value="<?php echo $editEvent['location'] ?? ''; ?>"
placeholder="Event Location">

<?php if($editEvent){ ?>
<button type="submit" name="update_event">Update Event</button>
<?php } else { ?>
<button type="submit" name="create_event">Create Event</button>
<?php } ?>

</form>



<!-- =====================
EVENT LIST
===================== -->

<div style="display:flex; justify-content:space-between; align-items:center; margin-top:50px;">
  <h2 style="margin:0;">All Events</h2>
  <a href="generate_pdf.php" target="_blank" style="background:#dc3545; color:#fff; padding:10px 16px; text-decoration:none; border-radius:6px; font-weight:bold;">
    &#128196; Download PDF Report
  </a>
</div>

<table class="admin-table">

<tr>
<th>Title</th>
<th>Date</th>
<th>Location</th>
<th>Participants</th>
<th>Action</th>
</tr>

<?php while($row = $events->fetch_assoc()){ ?>

<tr>

<td><?php echo $row['title']; ?></td>
<td><?php echo $row['event_date']; ?></td>
<td><?php echo $row['location']; ?></td>

<td>

<a class="view-btn"
href="participants.php?event_id=<?php echo $row['id']; ?>">
View
</a>

</td>

<td>

<a class="edit-btn"
href="admin.php?edit=<?php echo $row['id']; ?>">
Edit
</a>

<a class="delete-btn"
href="admin.php?delete=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this event?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>


<!-- =====================
  SEND REMINDERS SECTION
===================== -->
<div style="margin-top:50px;">
  <h2>&#128276; Email Reminders</h2>
  <p style="color:#555;font-size:14px;">Use the button below to manually send reminder emails for all events happening <strong>tomorrow</strong>. Duplicates are automatically skipped.</p>
  <form method="POST">
    <button type="submit" name="send_reminders"
      style="background:#1a73e8;color:#fff;border:none;padding:12px 28px;
             font-size:15px;border-radius:8px;cursor:pointer;
             transition:background 0.2s;"
      onmouseover="this.style.background='#1558b0'"
      onmouseout="this.style.background='#1a73e8'">
      &#9993; Send Reminders Now
    </button>
  </form>

  <?php if (!empty($reminderResults)): ?>
  <div style="margin-top:18px;background:#f8f9ff;border:1px solid #d0d9f0;
              border-radius:8px;padding:18px 20px;">
    <strong>Results:</strong>
    <ul style="margin:10px 0 0;padding-left:20px;font-size:14px;line-height:1.9;">
      <?php foreach ($reminderResults as $r): ?>
        <li><?php echo $r; ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
  <?php endif; ?>
</div>


<!-- =====================
  REMINDER LOG
===================== -->
<div style="margin-top:40px;margin-bottom:60px;">
  <h2>&#128203; Reminder Log (Last 20)</h2>
  <?php
  $logResult = $conn->query("
    SELECT reminder_logs.sent_at, users.full_name, users.email, events.title AS event_title
    FROM reminder_logs
    JOIN users  ON reminder_logs.user_id  = users.id
    JOIN events ON reminder_logs.event_id = events.id
    ORDER BY reminder_logs.sent_at DESC
    LIMIT 20
  ");
  ?>
  <table class="admin-table">
    <tr>
      <th>Sent At</th>
      <th>Participant</th>
      <th>Email</th>
      <th>Event</th>
    </tr>
    <?php if ($logResult && $logResult->num_rows > 0): ?>
      <?php while ($lr = $logResult->fetch_assoc()): ?>
      <tr>
        <td><?php echo htmlspecialchars($lr['sent_at']); ?></td>
        <td><?php echo htmlspecialchars($lr['full_name']); ?></td>
        <td><?php echo htmlspecialchars($lr['email']); ?></td>
        <td><?php echo htmlspecialchars($lr['event_title']); ?></td>
      </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="4" style="text-align:center;color:#999;">No reminders sent yet.</td></tr>
    <?php endif; ?>
  </table>
</div>

</main>
<?php include 'footer.php'; ?>
</body>
</html>