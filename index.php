<?php
// index.php - Page d'accueil : recherche AJAX + filtres + liste
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/session.php';

// Listes pour les menus déroulants du filtre
$plateformes = $pdo->query("SELECT * FROM plateformes ORDER BY id")->fetchAll();
$genres      = $pdo->query("SELECT * FROM genres ORDER BY nom")->fetchAll();

// On lance la recherche : ça remplit $annonces (et $recherche, $plateformeId...)
require __DIR__ . '/annonces/recherche_logique.php';

require_once __DIR__ . '/includes/header.php';
?>

<h1>Toutes les annonces</h1>

<!-- RECHERCHE + FILTRES. id="form-recherche" pour que le JS le retrouve -->
<form method="GET" action="" class="filtre" id="form-recherche">

    <input type="text" name="recherche" class="barre-recherche"
           placeholder="Rechercher un jeu, une console..."
           value="<?= htmlspecialchars($recherche) ?>">

    <select name="plateforme_id">
        <option value="">Toutes les plateformes</option>
        <?php foreach ($plateformes as $plateforme): ?>
            <option value="<?= $plateforme['id'] ?>"
                <?php if ($plateforme['id'] == $plateformeId) echo 'selected'; ?>>
                <?= htmlspecialchars($plateforme['nom']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="genre_id">
        <option value="">Tous les genres</option>
        <?php foreach ($genres as $genre): ?>
            <option value="<?= $genre['id'] ?>"
                <?php if ($genre['id'] == $genreId) echo 'selected'; ?>>
                <?= htmlspecialchars($genre['nom']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="number" name="prix_max" placeholder="Prix max (€)" value="<?= htmlspecialchars($prixMax) ?>">

    <button type="submit" class="btn">Rechercher</button>
    <a class="btn btn-secondaire" href="/JVL/index.php">Réinitialiser</a>
</form>

<!-- Les résultats : affichés par PHP au chargement, puis mis à jour en AJAX -->
<div id="resultats">
    <?php require __DIR__ . '/annonces/cartes.php'; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>