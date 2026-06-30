<?php
// includes/header.php
// En-tête commun à toutes les pages (barre de navigation)
require_once __DIR__ . '/session.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>JVL - Petites annonces jeux vidéo</title>
    <link rel="stylesheet" href="/JVL/css/style.css">
</head>
<body>
    <header class="site-header">
        <a href="/JVL/index.php" class="logo">🎮 JVL</a>

        <nav class="nav">
            <a href="/JVL/index.php">Annonces</a>

            <?php if (estConnecte()): ?>
                <!-- Liens visibles seulement si connecté -->
                <a href="/JVL/annonces/creer.php">+ Déposer une annonce</a>
                <a href="/JVL/messages/messagerie.php">Messages</a>
                <a href="/JVL/compte/profil.php">Mon compte</a>
                <a href="/JVL/compte/deconnexion.php">Déconnexion</a>
            <?php else: ?>
                <!-- Liens visibles si NON connecté -->
                <a href="/JVL/compte/connexion.php">Connexion</a>
                <a href="/JVL/compte/inscription.php">Inscription</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="container">