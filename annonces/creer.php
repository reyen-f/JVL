<?php
// annonces/creer.php - Déposer une nouvelle annonce
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';

exigerConnexion();

// On récupère les plateformes et les genres pour les menus déroulants
$requete = $pdo->query("SELECT * FROM plateformes ORDER BY id");
$plateformes = $requete->fetchAll();

$requete = $pdo->query("SELECT * FROM genres ORDER BY nom");
$genres = $requete->fetchAll();

$titre       = '';
$prix        = '';
$description = '';
$erreurs     = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre        = trim($_POST['titre']);
    $prix         = trim($_POST['prix']);
    $description  = trim($_POST['description']);
    $plateformeId = $_POST['plateforme_id'];
    $genreId      = $_POST['genre_id'];

    if ($titre === '') {
        $erreurs[] = "Le titre est obligatoire.";
    }
    if ($prix === '') {
        $erreurs[] = "Le prix est obligatoire.";
    }
    if ($description === '') {
        $erreurs[] = "La description est obligatoire.";
    }
    if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== 0) {
        $erreurs[] = "La photo est obligatoire.";
    }

    if (count($erreurs) === 0) {

        // On enregistre la photo dans le dossier /uploads
        $nomPhoto = uniqid() . '_' . $_FILES['photo']['name'];
        $destination = __DIR__ . '/../uploads/' . $nomPhoto;
        move_uploaded_file($_FILES['photo']['tmp_name'], $destination);

        // On enregistre l'annonce en base
        $requete = $pdo->prepare("
            INSERT INTO annonces (user_id, plateforme_id, genre_id, titre, prix, description, photo)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $requete->execute([
            userId(),
            $plateformeId,
            $genreId,
            $titre,
            $prix,
            $description,
            $nomPhoto
        ]);

        header('Location: /JVL/index.php');
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="form">
    <h1>Déposer une annonce</h1>

    <?php foreach ($erreurs as $erreur): ?>
        <div class="alerte alerte-erreur"><?= htmlspecialchars($erreur) ?></div>
    <?php endforeach; ?>

    <form method="POST" action="" enctype="multipart/form-data">

        <label>Titre *</label>
        <input type="text" name="titre" value="<?= htmlspecialchars($titre) ?>">

        <label>Prix (€) *</label>
        <input type="number" name="prix" step="0.01" value="<?= htmlspecialchars($prix) ?>">

        <label>Plateforme</label>
        <select name="plateforme_id">
            <?php foreach ($plateformes as $plateforme): ?>
                <option value="<?= $plateforme['id'] ?>"><?= htmlspecialchars($plateforme['nom']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Genre</label>
        <select name="genre_id">
            <?php foreach ($genres as $genre): ?>
                <option value="<?= $genre['id'] ?>"><?= htmlspecialchars($genre['nom']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Description *</label>
        <textarea name="description"><?= htmlspecialchars($description) ?></textarea>

        <label>Photo *</label>
        <input type="file" name="photo" accept="image/*">

        <button type="submit" class="btn">Publier l'annonce</button>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>