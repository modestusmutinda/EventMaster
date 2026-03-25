<?php
/**
 * PHPMailer Exception class.
 * Sourced from: https://github.com/PHPMailer/PHPMailer
 * License: LGPL 2.1
 */
namespace PHPMailer\PHPMailer;

class Exception extends \Exception
{
    public function errorMessage()
    {
        return '<strong>' . htmlspecialchars($this->getMessage(), ENT_COMPAT | ENT_HTML401) . "</strong><br />\n";
    }
}
