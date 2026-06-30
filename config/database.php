<?php
// config/database.php
// Connexion à la base de données avec PDO

// --- Paramètres de connexion ---
$host    = 'localhost';        // serveur
$dbname  = 'leboncoin_jv';     // nom de ta base de données
$user    = 'root';             // identifiant MySQL
$password = 'root';            // mot de passe (souvent 'root' sur MAMP)
$charset = 'utf8mb4';          // pour gérer les accents et emojis

// --- Options PDO ---
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // affiche les erreurs SQL
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // résultats en tableau associatif
    PDO::ATTR_EMULATE_PREPARES   => false,                    // vraies requêtes préparées (sécurité)
];

// --- Tentative de connexion ---
try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
    $pdo = new PDO($dsn, $user, $password, $options);
} catch (PDOException $e) {
    // En cas d'échec, on arrête tout et on affiche un message
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}