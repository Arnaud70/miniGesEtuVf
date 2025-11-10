<?php
// force_logout.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Détruire complètement la session
$_SESSION = array();

// Détruire le cookie de session
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Détruire la session
session_destroy();

echo "✅ Session complètement détruite. Vous êtes maintenant déconnecté.";
?>