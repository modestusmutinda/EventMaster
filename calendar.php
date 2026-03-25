<?php
require_once 'db.php';

// Get month & year
$month = isset($_GET['month']) ? $_GET['month'] : date('m');
$year  = isset($_GET['year']) ? $_GET['year'] : date('Y');

$today = date('Y-m-d');

$firstDay = mktime(0, 0, 0, $month, 1, $year);
$daysInMonth = date('t', $firstDay);
$dayOfWeek = date('w', $firstDay);

// Fetch events
$events = [];
$result = $conn->query("SELECT * FROM events");

while ($row = $result->fetch_assoc()) {
    $events[$row['event_date']][] = $row;
}

// Month navigation
$prevMonth = $month - 1;
$nextMonth = $month + 1;
$prevYear = $year;
$nextYear = $year;

if ($prevMonth < 1) {
    $prevMonth = 12;
    $prevYear--;
}
if ($nextMonth > 12) {
    $nextMonth = 1;
    $nextYear++;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Calendar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<div class="calendar-page container">

    <h2>Event Calendar</h2>

    <!-- NAVIGATION -->
    <div class="calendar-nav">
        <a href="?month=<?=$prevMonth?>&year=<?=$prevYear?>">← Prev</a>
        <span><?= date('F Y', $firstDay); ?></span>
        <a href="?month=<?=$nextMonth?>&year=<?=$nextYear?>">Next →</a>
    </div>

    <!-- CALENDAR -->
    <div class="calendar-container">

        <!-- Weekdays -->
        <div class="calendar-weekdays">
            <div>Sun</div><div>Mon</div><div>Tue</div>
            <div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
        </div>

        <!-- Days -->
        <div class="calendar-days">

        <?php
        // Empty slots
        for ($i = 0; $i < $dayOfWeek; $i++) {
            echo "<div class='calendar-day empty'></div>";
        }

        $currentDay = 1;

        while ($currentDay <= $daysInMonth) {

            $date = $year . '-' .
                str_pad($month, 2, "0", STR_PAD_LEFT) . '-' .
                str_pad($currentDay, 2, "0", STR_PAD_LEFT);

            $isToday = ($date == $today) ? "today" : "";

            echo "<div class='calendar-day $isToday' onclick=\"openModal('$date')\">";
            echo "<span class='day-number'>$currentDay</span>";

            if (isset($events[$date])) {
                foreach ($events[$date] as $event) {
                    echo "<div class='event-bar'>{$event['title']}</div>";
                }
            }

            echo "</div>";

            $currentDay++;
        }
        ?>

        </div>
    </div>
</div>

<!-- MODAL -->
<div id="eventModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal()">&times;</span>
        <h3>Event Details</h3>
        <div id="modalEvents"></div>
    </div>
</div>

<script>
const eventsData = <?php echo json_encode($events); ?>;

function openModal(date) {
    const modal = document.getElementById("eventModal");
    const content = document.getElementById("modalEvents");

    content.innerHTML = "";

    if (eventsData[date]) {
        eventsData[date].forEach(event => {
            content.innerHTML += `
                <div class="modal-event">
                    <h4>${event.title}</h4>
                    <p><strong>Date:</strong> ${event.event_date}</p>
                    <p><strong>Location:</strong> ${event.location || 'N/A'}</p>
                    <p>${event.description || ''}</p>
                </div>
            `;
        });
    } else {
        content.innerHTML = "<p>No events for this day</p>";
    }

    modal.style.display = "flex";
}

function closeModal() {
    document.getElementById("eventModal").style.display = "none";
}
</script>
<?php include 'footer.php'; ?>
</body>
</html>