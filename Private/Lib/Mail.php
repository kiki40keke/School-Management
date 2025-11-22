<?php

namespace App\Lib;

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

class Mail
{
    const FROM_EMAIL = 'contact@eta-edu.org';
    const FROM_NAME = 'Ecole de technologie avancée (ETA)';
    const SMTP_HOST = 'smtp.titan.email';
    const SMTP_PORT = 587;
    const SMTP_USERNAME = 'contact@eta-edu.org';
    const SMTP_PASSWORD = 'Kiki40@kiki40';

    public function sendMailByAdmin($subject, $body, $replymail, $replyname, $cc_email=null): bool
    {
        $to = 'infoetadm@gmail.com';

        if (!$this->isValidEmail(self::FROM_EMAIL) || !$this->isValidEmail($to) || !$this->isValidEmail($replymail)) {
            return false;
        }

        return $this->sendMail($to, $replymail, $replyname, $subject, $body, $cc_email);
    }

    public function sendMailByCustomer($subject, $body, $to, $cc_email=null) :bool
    {
        if (!$this->isValidEmail(self::FROM_EMAIL) || !$this->isValidEmail($to)) {
            return false;
        }

        return $this->sendMail($to, self::FROM_EMAIL, self::FROM_NAME, $subject, $body, $cc_email);
    }

    private function sendMail($to, $replymail, $replyname, $subject, $body, $cc_email=null): bool
    {
        $mail = new PHPMailer();

        try {
            $mail->isSMTP();
            $mail->Host = self::SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = self::SMTP_USERNAME;
            $mail->Password = self::SMTP_PASSWORD;
            $mail->Port = self::SMTP_PORT;

            $mail->isHTML();
            $mail->CharSet = 'UTF-8';
            $mail->setFrom(self::FROM_EMAIL, self::FROM_NAME);
            $mail->addAddress($to);
            $mail->addReplyTo($replymail, $replyname);
            $mail->Subject = $subject;
            $mail->Body = $body;

            if (!empty($cc_email)) {
                if (is_array($cc_email)) {
                    foreach ($cc_email as $cc) {
                        $mail->addCC($cc);
                    }
                } else {
                    $mail->addCC($cc_email);
                }
            }
            

            if ($mail->send()) {
                return true;
            } else {
                error_log('Error sending email: ' . $mail->ErrorInfo);
                return false;
            }
        } catch (Exception $e) {
            error_log('Exception caught: ' . $e->getMessage());
            return false;
        }
    }

    private function isValidEmail($email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}

