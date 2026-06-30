<?php
// annonces/supprimer.php - Supprimer une annonce (avec confirmation)
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';

exigerConnexion();

$id = $_GET['id'];

// On récupère l'annonce
$requete = $pdo->prepare("SELECT * FROM annonces WHERE id = ?");
$requete->execute([$id]);
$annonce = $requete->fetch();

// Sécurité : elle existe ET elle m'appartient ?
if (!$annonce || $annonce['user_id'] != userId()) {
    header('Location: /JVL/index.php');
    exit;
}

// Si l'utilisateur a confirmé (bouton "Oui, supprimer" envoyé en POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $requete = $pdo->prepare("DELETE FROM annonces WHERE id = ?");
    $requete->execute([$id]);

    header('Location: /JVL/compte/profil.php');
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="form">
    <h1>Supprimer l'annonce</h1>

    <!-- Message d'avertissement avant suppression -->
    <div class="alerte alerte-erreur">
        Es-tu sûr de vouloir supprimer « <?= htmlspecialchars($annonce['titre']) ?> » ?
        Cette action est définitive.
    </div>

    <!-- Le formulaire en POST sert à confirmer la suppression -->
    <form method="POST" action="">
        <button type="submit" class="btn btn-danger">Oui, supprimer</button>
        <a class="btn btn-secondaire" href="/JVL/compte/profil.php">Annuler</a>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>