<?php

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use App\Core\Env;

class MailService
{
    private function loadTemplate(string $templatePath, array $variables): string
    {
        $templateContent = file_get_contents($templatePath);
        foreach ($variables as $key => $value) {
            $templateContent = str_replace(
                "{{" . $key . "}}",
                $value,
                $templateContent
            );
        }
        return $templateContent;
    }

    public function sendEmail(
        array $toAddresses,
        string $subject,
        string $templatePath,
        array $templateVars = [],
        array $attachments = []
    ): void {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = Env::get("SMTP_HOST", "smtp.gmail.com");
            $mail->SMTPAuth = true;
            $mail->Username = Env::get("SMTP_USER");
            $mail->Password = Env::get("SMTP_PASS");
            $mail->SMTPSecure = Env::get(
                "SMTP_ENCRYPTION",
                PHPMailer::ENCRYPTION_STARTTLS
            );
            $mail->Port = (int) Env::get("SMTP_PORT", 587);

            $mail->setFrom(
                Env::get("MAIL_FROM_ADDRESS", "no-reply@example.com"),
                Env::get("MAIL_FROM_NAME", "Mon App")
            );

            // Ajouter les destinataires (multienvoi)
            foreach ($toAddresses as $address) {
                $mail->addAddress($address);
            }

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $this->loadTemplate($templatePath, $templateVars);

            // Ajout des pièces jointes
            foreach ($attachments as $filePath) {
                if (file_exists($filePath)) {
                    $mail->addAttachment($filePath);
                }
            }

            $mail->send();
        } catch (Exception $e) {
            echo "Erreur lors de l'envoi : {$mail->ErrorInfo}\n";
        }
    }
}
