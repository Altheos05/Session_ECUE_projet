<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/mail.php';

class Mail {
    protected $mailer;

    public function __construct() {
        $this->mailer = new PHPMailer(true);
        $this->configure();
    }

    protected function configure() {
        // Configuration du serveur
        // $this->mailer->SMTPDebug = SMTP::DEBUG_SERVER; // Décommenter pour le debug
        $this->mailer->isSMTP();
        $this->mailer->Host       = MAIL_HOST;
        $this->mailer->SMTPAuth   = (MAIL_USERNAME !== null);
        $this->mailer->Username   = MAIL_USERNAME;
        $this->mailer->Password   = MAIL_PASSWORD;
        $this->mailer->SMTPSecure = MAIL_ENCRYPTION;
        $this->mailer->Port       = MAIL_PORT;

        // Encodage
        $this->mailer->CharSet = 'UTF-8';
    }

    public function send($to, $subject, $body) {
        try {
            // Destinataires et expéditeur
            $this->mailer->setFrom(MAIL_FROM_ADDRESS, MAIL_FROM_NAME);
            $this->mailer->addAddress($to);

            // Contenu
            $this->mailer->isHTML(true);
            $this->mailer->Subject = $subject;
            $this->mailer->Body    = $body;
            $this->mailer->AltBody = strip_tags($body);

            $this->mailer->send();
            return true;
        } catch (Exception $e) {
            // Log l'erreur au lieu de l'afficher
            error_log("Message could not be sent. Mailer Error: {$this->mailer->ErrorInfo}");
            return false;
        }
    }
}
