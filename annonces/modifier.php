<?php
// annonces/modifier.php - Modifier une annonce existante
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';

exigerConnexion();

$id = $_GET['id'];

$requete = $pdo->prepare("SELECT * FROM annonces WHERE id = ?");
$requete->execute([$id]);
$annonce = $requete->fetch();

// L'annonce existe ET m'appartient ?
if (!$annonce || $annonce['user_id'] != userId()) {
    header('Location: /JVL/index.php');
    exit;
}

// Listes pour les menus déroulants
$requete = $pdo->query("SELECT * FROM plateformes ORDER BY id");
$plateformes = $requete->fetchAll();

$requete = $pdo->query("SELECT * FROM genres ORDER BY nom");
$genres = $requete->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre        = trim($_POST['titre']);
    $prix         = trim($_POST['prix']);
    $description  = trim($_POST['description']);
    $plateformeId = $_POST['plateforme_id'];
    $genreId      = $_POST['genre_id'];

    $requete = $pdo->prepare("
        UPDATE annonces
        SET titre = ?, prix = ?, description = ?, plateforme_id = ?, genre_id = ?
        WHERE id = ?
    ");
    $requete->execute([$titre, $prix, $description, $plateformeId, $genreId, $id]);

    header('Location: /JVL/compte/profil.php');
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="form">
    <h1>Modifier l'annonce</h1>

    <form method="POST" action="">

        <label>Titre</label>
        <input type="text" name="titre" value="<?= htmlspecialchars($annonce['titre']) ?>">

        <label>Prix (€)</label>
        <input type="number" name="prix" step="0.01" value="<?= htmlspecialchars($annonce['prix']) ?>">

        <label>Plateforme</label>
        <select name="plateforme_id">
            <?php foreach ($plateformes as $plateforme): ?>
                <option value="<?= $plateforme['id'] ?>"
                    <?php if ($plateforme['id'] == $annonce['plateforme_id']) echo 'selected'; ?>>
                    <?= htmlspecialchars($plateforme['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Genre</label>
        <select name="genre_id">
            <?php foreach ($genres as $genre): ?>
                <option value="<?= $genre['id'] ?>"
                    <?php if ($genre['id'] == $annonce['genre_id']) echo 'selected'; ?>>
                    <?= htmlspecialchars($genre['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Description</label>
        <textarea name="description"><?= htmlspecialchars($annonce['description']) ?></textarea>

        <button type="submit" class="btn">Enregistrer</button>
        <a class="btn btn-secondaire" href="/JVL/compte/profil.php">Annuler</a>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>