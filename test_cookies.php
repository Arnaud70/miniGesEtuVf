<?php
// test_cookies.php
header('Content-Type: text/plain');
session_start();

echo "=== TEST DES COOKIES ===\n\n";

// Test 1: Cookies existants
echo "Cookies reçus:\n";
foreach($_COOKIE as $name => $value) {
    echo "- $name: $value\n";
}

// Test 2: Session
echo "\nSession:\n";
foreach($_SESSION as $name => $value) {
    echo "- $name: $value\n";
}

// Test 3: Définir un cookie de test
setcookie('test_cookie', 'valeur_test', time() + 3600, '/');
echo "\n✅ Cookie de test défini\n";

// Test 4: Vérifier la configuration PHP
echo "\nConfiguration PHP:\n";
echo "session.cookie_httponly: " . ini_get('session.cookie_httponly') . "\n";
echo "session.cookie_secure: " . ini_get('session.cookie_secure') . "\n";

echo "\n=== TEST TERMINÉ ===\n";
?>