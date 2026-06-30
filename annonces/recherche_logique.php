<?php
// annonces/recherche_logique.php
// Logique de recherche partagée entre index.php (page entière)
// et recherche_ajax.php (mise à jour en direct).
// On suppose que $pdo existe déjà (database.php inclus avant).

// Valeurs choisies (vides au départ)
$recherche    = '';
$plateformeId = '';
$genreId      = '';
$prixMax      = '';

if (isset($_GET['recherche']))     { $recherche    = trim($_GET['recherche']); }
if (isset($_GET['plateforme_id'])) { $plateformeId = $_GET['plateforme_id']; }
if (isset($_GET['genre_id']))      { $genreId      = $_GET['genre_id']; }
if (isset($_GET['prix_max']))      { $prixMax      = $_GET['prix_max']; }

// On construit la requête petit à petit selon ce qui est rempli
$sql = "SELECT * FROM annonces WHERE 1=1";
$valeurs = [];

// Recherche par titre : LIKE cherche les titres qui CONTIENNENT le texte
if ($recherche !== '') {
    $sql .= " AND titre LIKE ?";
    $valeurs[] = '%' . $recherche . '%';
}
if ($plateformeId !== '') {
    $sql .= " AND plateforme_id = ?";
    $valeurs[] = $plateformeId;
}
if ($genreId !== '') {
    $sql .= " AND genre_id = ?";
    $valeurs[] = $genreId;
}
if ($prixMax !== '') {
    $sql .= " AND prix <= ?";
    $valeurs[] = $prixMax;
}

$sql .= " ORDER BY date_creation DESC";

$requete = $pdo->prepare($sql);
$requete->execute($valeurs);
$annonces = $requete->fetchAll();