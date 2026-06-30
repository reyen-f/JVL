<?php
// includes/session.php
// Gestion de la session utilisateur

// Démarre la session si elle n'est pas déjà ouverte
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Renvoie true si l'utilisateur est connecté, false sinon
function estConnecte() {
    return isset($_SESSION['user_id']);
}

// Renvoie l'id de l'utilisateur connecté (ou null s'il n'y en a pas)
function userId() {
    if (isset($_SESSION['user_id'])) {
        return $_SESSION['user_id'];
    }
    return null;
}

// Oblige la connexion : redirige vers la page de connexion si pas connecté
function exigerConnexion() {
    if (!estConnecte()) {
        header('Location: /JVL/compte/connexion.php');
        exit;
    }
}