<?php
require_once 'includes/config.php';

// Détruire toutes les données de session
session_destroy();

// Supprimer le cookie de session
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Message flash
session_start();
$_SESSION['flash_message'] = 'Vous avez été déconnecté avec succès.';

// Rediriger vers la page d'accueil
header('Location: index.php');
exit;
?>
