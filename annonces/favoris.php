<?php
// annonces/favoris.php - Ajouter ou retirer une annonce des favoris
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';

exigerConnexion();

$annonceId = $_GET['id'];
$idUtilisateur = userId();

// Cette annonce est-elle déjà dans mes favoris ?
$requete = $pdo->prepare("SELECT id FROM favoris WHERE user_id = ? AND annonce_id = ?");
$requete->execute([$idUtilisateur, $annonceId]);
$dejaFavori = $requete->fetch();

if ($dejaFavori) {
    // Déjà en favori → on le retire
    $requete = $pdo->prepare("DELETE FROM favoris WHERE user_id = ? AND annonce_id = ?");
    $requete->execute([$idUtilisateur, $annonceId]);
} else {
    // Pas encore → on l'ajoute
    $requete = $pdo->prepare("INSERT INTO favoris (user_id, annonce_id) VALUES (?, ?)");
    $requete->execute([$idUtilisateur, $annonceId]);
}

// On revient sur la page de l'annonce
header('Location: /JVL/annonces/detail.php?id=' . $annonceId);
exit;