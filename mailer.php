<?php
/**
 * mailer.php
 * -------------------------------------------------------
 * Reusable helper to send a reminder email to a participant.
 * Uses the official PHPMailer class via Composer.
 */
require_once __DIR__ . '/mailer_config.php';
require_once __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Send a reminder email to one participant.
 *
 * @param string $toEmail    Recipient's email address
 * @param string $toName     Recipient's full name
 * @param string $eventTitle Title of the event
 * @param string $eventDate  Event date string (e.g. "2026-03-18")
 * @return bool  true on success
 * @throws Exception on SMTP failure
 */
function sendReminderEmail($toEmail, $toName, $eventTitle, $eventDate)
{
    // Format date nicely: "Wednesday, 18 March 2026"
    $datePretty = date('l, j F Y', strtotime($eventDate));
    $subject = "Reminder: \"$eventTitle\" is Tomorrow!";

    $bodyHtml = "
    <!DOCTYPE html>
    <html>
    <head>
      <meta charset='UTF-8'>
      <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 0; }
        .wrapper { max-width: 600px; margin: 40px auto; background: #ffffff;
                   border-radius: 10px; overflow: hidden;
                   box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .header  { background: linear-gradient(135deg, #1a73e8, #0d47a1);
                   padding: 36px 30px; text-align: center; }
        .header h1 { color: #fff; margin: 0; font-size: 26px; letter-spacing: 1px; }
        .header p  { color: #c7daff; margin: 6px 0 0; font-size: 14px; }
        .body    { padding: 36px 30px; }
        .body p  { color: #444; line-height: 1.7; font-size: 15px; }
        .event-box { background: #f0f4ff; border-left: 4px solid #1a73e8;
                     border-radius: 6px; padding: 18px 20px; margin: 24px 0; }
        .event-box .label { font-size: 12px; color: #888; text-transform: uppercase;
                            letter-spacing: 1px; margin: 0 0 4px; }
        .event-box .value { font-size: 18px; font-weight: bold; color: #1a1a2e; margin: 0; }
        .footer  { background: #f4f6f9; text-align: center;
                   padding: 18px; font-size: 12px; color: #aaa; }
      </style>
    </head>
    <body>
      <div class='wrapper'>
        <div class='header'>
          <h1>⏰ Event Reminder</h1>
          <p>MUST Event Management System</p>
        </div>
        <div class='body'>
          <p>Dear <strong>" . htmlspecialchars($toName) . "</strong>,</p>
          <p>This is a friendly reminder that you are registered for an event happening <strong>tomorrow</strong>. Don't miss it!</p>
          <div class='event-box'>
            <p class='label'>Event</p>
            <p class='value'>" . htmlspecialchars($eventTitle) . "</p>
          </div>
          <div class='event-box'>
            <p class='label'>Date</p>
            <p class='value'>📅 $datePretty</p>
          </div>
          <p>Please make sure you are prepared and on time. We look forward to seeing you there!</p>
          <p style='margin-top:28px;'>Best regards,<br><strong>MUST-EMS Team</strong></p>
        </div>
        <div class='footer'>
          &copy; " . date('Y') . " MUST Event Management System &mdash; Automated Reminder
        </div>
      </div>
    </body>
    </html>
    ";

    $mail = new PHPMailer(true);
    
    // Server settings
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USERNAME;
    $mail->Password   = SMTP_PASSWORD;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = SMTP_PORT;

    // Recipients
    $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
    $mail->addAddress($toEmail, $toName);

    // Content
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = $bodyHtml;
    $mail->AltBody = strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $bodyHtml));

    $mail->send();
    return true;
}
