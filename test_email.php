<?php
// test_email.php
header('Content-Type: text/plain');

echo "=== TEST CONFIGURATION EMAIL ===\n\n";

// Test de la fonction mail
$test_email = "test@example.com";
$test_subject = "Test email configuration";
$test_message = "Ceci est un test de la configuration email.";

echo "Test d'envoi d'email à: $test_email\n";

$success = mail($test_email, $test_subject, $test_message);

if ($success) {
    echo "✅ Email envoyé avec succès (ou simulé)\n";
} else {
    echo "❌ Échec de l'envoi d'email\n";
    echo "Vérifiez la configuration SMTP de votre serveur\n";
}

// Informations sur la configuration
echo "\n=== CONFIGURATION PHP ===\n";
echo "SMTP: " . ini_get('SMTP') . "\n";
echo "smtp_port: " . ini_get('smtp_port') . "\n";
echo "sendmail_from: " . ini_get('sendmail_from') . "\n";
echo "sendmail_path: " . ini_get('sendmail_path') . "\n";
?>