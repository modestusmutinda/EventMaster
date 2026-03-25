<?php
session_start();
require_once 'db.php';

if($_SESSION['role']!='admin'){
header("Location: login.php");
}

$event_id = $_GET['event_id'];

$stmt = $conn->prepare("
SELECT users.full_name, users.email
FROM registrations
JOIN users ON registrations.user_id = users.id
WHERE registrations.event_id=?
");

$stmt->bind_param("i",$event_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>

<head>
<title>Event Participants</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="a-style.css">
</head>

<body>

<div class="admin-container">

<h1>Registered Participants</h1>

<table class="admin-table">

<tr>
<th>Name</th>
<th>Email</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>
<td><?php echo $row['full_name']; ?></td>
<td><?php echo $row['email']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>