<?php
session_start();
require_once 'db.php';
require_once 'vendor/autoload.php';

use Dompdf\Dompdf;

// Security check: Must be an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Unauthorized access.");
}

// Fetch events and participant count
$query = "
    SELECT e.title, e.event_date, COUNT(r.user_id) AS total_participants
    FROM events e
    LEFT JOIN registrations r ON e.id = r.event_id
    GROUP BY e.id
    ORDER BY e.event_date ASC
";
$result = $conn->query($query);

// Build HTML content for the PDF
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: "Helvetica", "Arial", sans-serif; font-size: 14px; color: #333; }
        h1 { text-align: center; color: #1a73e8; }
        .timestamp { text-align: right; font-size: 12px; color: #666; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f4f6f9; color: #333; font-weight: bold; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>
    <h1>Event Participation Report</h1>
    <div class="timestamp">Generated on: ' . date('Y-m-d H:i:s') . '</div>
    <table>
        <thead>
            <tr>
                <th>Event Title</th>
                <th>Event Date</th>
                <th>Total Participants</th>
            </tr>
        </thead>
        <tbody>
';

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $html .= '<tr>';
        $html .= '<td>' . htmlspecialchars($row['title']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['event_date']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['total_participants']) . '</td>';
        $html .= '</tr>';
    }
} else {
    $html .= '<tr><td colspan="3" style="text-align:center;">No events found.</td></tr>';
}

$html .= '
        </tbody>
    </table>
</body>
</html>
';

// Initialize Dompdf
$dompdf = new Dompdf();
$dompdf->loadHtml($html);

// (Optional) Setup the paper size and orientation
$dompdf->setPaper('A4', 'portrait');

// Render the HTML as formated PDF
$dompdf->render();

// Output the generated PDF to Browser
$dompdf->stream("event_participation_report.pdf", ["Attachment" => true]);
