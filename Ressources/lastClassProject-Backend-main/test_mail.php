<?php
declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Core\Env;
use App\Services\MailService;

Env::load();

$mailService = new MailService();

$to = Env::get('MAIL_FROM_ADDRESS');
$subject = 'Test de configuration SMTP';
$templatePath = __DIR__ . '/templates/emails/welcome.html'; // Assurez-vous que ce template existe
$templateVars = [
    'userName' => 'Utilisateur de test',
    'userEmail' => 'test@example.com'
];

if ($to) {
    $mailService->sendEmail([$to], $subject, $templatePath, $templateVars);
} else {
    echo "L'adresse e-mail du destinataire n'est pas configurée dans le fichier .env.\n";
}
