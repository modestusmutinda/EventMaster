<?php
/**
 * Lightweight SMTP Mailer
 * A self-contained, dependency-free SMTP client for Gmail (STARTTLS).
 * No Composer or external libraries required.
 * ----------------------------------------------------------------
 * Uses PHP's native stream_socket_client with TLS negotiation.
 */
class SmtpMailer
{
    private $host;
    private $port;
    private $username;
    private $password;
    private $fromEmail;
    private $fromName;
    private $socket;
    private $lastResponse;

    public function __construct($host, $port, $username, $password, $fromEmail, $fromName)
    {
        $this->host      = $host;
        $this->port      = $port;
        $this->username  = $username;
        $this->password  = $password;
        $this->fromEmail = $fromEmail;
        $this->fromName  = $fromName;
    }

    /**
     * Send an email.
     *
     * @param string $toEmail  Recipient email
     * @param string $toName   Recipient display name
     * @param string $subject  Subject line
     * @param string $bodyHtml HTML body
     * @return bool
     * @throws Exception
     */
    public function send($toEmail, $toName, $subject, $bodyHtml)
    {
        // Open plain TCP connection
        $errno = $errstr = null;
        $this->socket = @stream_socket_client(
            "tcp://{$this->host}:{$this->port}",
            $errno, $errstr, 15
        );
        if (!$this->socket) {
            throw new Exception("SMTP connect failed [{$errno}]: $errstr");
        }
        stream_set_timeout($this->socket, 15);

        $this->read();                              // 220 greeting

        $this->cmd("EHLO localhost");              // EHLO
        $this->cmd("STARTTLS");                    // Start TLS upgrade

        // Upgrade socket to TLS
        if (!stream_socket_enable_crypto($this->socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            throw new Exception("TLS negotiation failed.");
        }

        $this->cmd("EHLO localhost");              // Re-EHLO after TLS

        // AUTH LOGIN
        $this->cmd("AUTH LOGIN");
        $this->cmd(base64_encode($this->username));
        $this->cmd(base64_encode($this->password));

        // Envelope
        $this->cmd("MAIL FROM:<{$this->fromEmail}>");
        $this->cmd("RCPT TO:<{$toEmail}>");
        $this->cmd("DATA");

        // Build RFC-compliant message
        $boundary = md5(uniqid(rand(), true));
        $fromNameEncoded = '=?UTF-8?B?' . base64_encode($this->fromName) . '?=';
        $toNameEncoded   = '=?UTF-8?B?' . base64_encode($toName) . '?=';
        $subjectEncoded  = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $date = date('r');
        $messageId = '<' . md5(uniqid()) . '@' . gethostname() . '>';

        $headers  = "Date: $date\r\n";
        $headers .= "Message-ID: $messageId\r\n";
        $headers .= "From: $fromNameEncoded <{$this->fromEmail}>\r\n";
        $headers .= "To: $toNameEncoded <$toEmail>\r\n";
        $headers .= "Subject: $subjectEncoded\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: multipart/alternative; boundary=\"$boundary\"\r\n";
        $headers .= "\r\n"; // End headers

        $plainText = strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $bodyHtml));
        $plainText = html_entity_decode($plainText, ENT_QUOTES, 'UTF-8');

        $body  = "--$boundary\r\n";
        $body .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $body .= "Content-Transfer-Encoding: base64\r\n\r\n";
        $body .= chunk_split(base64_encode($plainText)) . "\r\n";
        $body .= "--$boundary\r\n";
        $body .= "Content-Type: text/html; charset=UTF-8\r\n";
        $body .= "Content-Transfer-Encoding: base64\r\n\r\n";
        $body .= chunk_split(base64_encode($bodyHtml)) . "\r\n";
        $body .= "--$boundary--\r\n";

        // Send message body — lines starting with "." must be dot-stuffed
        $message = $headers . $body;
        $message = preg_replace('/^\.$/m', '..', $message);
        $this->write($message . "\r\n.");
        $this->read(); // 250 OK

        $this->cmd("QUIT");
        fclose($this->socket);

        return true;
    }

    /** Send a command and read the response */
    private function cmd($command)
    {
        $this->write($command . "\r\n");
        return $this->read();
    }

    /** Write raw data to the socket */
    private function write($data)
    {
        fwrite($this->socket, $data);
    }

    /** Read a response from the socket (handles multi-line responses) */
    private function read()
    {
        $response = '';
        while ($line = fgets($this->socket, 515)) {
            $response .= $line;
            // A line with a space after the 3-digit code = last line
            if (substr($line, 3, 1) === ' ') {
                break;
            }
        }
        $this->lastResponse = $response;
        $code = (int) substr($response, 0, 3);
        if ($code >= 400) {
            throw new Exception("SMTP Error $code: $response");
        }
        return $response;
    }
}
