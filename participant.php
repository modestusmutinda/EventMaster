<?php
session_start();
require_once 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle event registration
if(isset($_POST['register_event'])){
    $event_id = $_POST['event_id'];

    // Prevent duplicate registration
    $check = $conn->prepare("SELECT id FROM registrations WHERE user_id=? AND event_id=?");
    $check->bind_param("ii",$user_id,$event_id);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows == 0){
        $stmt = $conn->prepare("INSERT INTO registrations (user_id,event_id) VALUES (?,?)");
        $stmt->bind_param("ii",$user_id,$event_id);
        $stmt->execute();
    }
}

// Fetch all events
$events = $conn->query("SELECT * FROM events ORDER BY event_date ASC");

// Fetch registered events
$myEvents = $conn->prepare("
SELECT events.title, events.event_date, events.location
FROM registrations
JOIN events ON registrations.event_id = events.id
WHERE registrations.user_id=?
");

$myEvents->bind_param("i",$user_id);
$myEvents->execute();
$registered = $myEvents->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Participant Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<?php include 'header.php'; ?>

<main class="dashboard-container">

<h1>Welcome <?php echo $_SESSION['name']; ?></h1>

<h2>Available Events</h2>

<table border="1" width="100%" cellpadding="10">
<tr>
<th>Event</th>
<th>Date</th>
<th>Location</th>
<th>Action</th>
</tr>

<?php while($event = $events->fetch_assoc()) { ?>

<tr>

<td><?php echo $event['title']; ?></td>
<td><?php echo $event['event_date']; ?></td>
<td><?php echo $event['location']; ?></td>

<td>

<form method="POST">

<input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">

<button type="submit" name="register_event">
Register
</button>

</form>

</td>

</tr>

<?php } ?>

</table>


<h2 style="margin-top:50px;">My Registered Events</h2>

<table border="1" width="100%" cellpadding="10">

<tr>
<th>Event</th>
<th>Date</th>
<th>Location</th>
</tr>

<?php while($row = $registered->fetch_assoc()) { ?>

<tr>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['event_date']; ?></td>
<td><?php echo $row['location']; ?></td>
</tr>

<?php } ?>

</table>

</main>
<?php include 'footer.php'; ?>
</body>
</html>