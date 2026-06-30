<?php
// compte/deconnexion.php
require_once __DIR__ . '/../includes/session.php';

// On vide et on détruit la session
$_SESSION = [];
session_destroy();

// Retour à l'accueil
header('Location: /JVL/index.php');
exit;