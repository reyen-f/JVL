<?php
// messages/envoyer.php - Envoyer un message à propos d'une annonce
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';

exigerConnexion();

// Id de l'annonce concernée (dans l'URL)
$annonceId = $_GET['annonce_id'];

// On récupère l'annonce et son propriétaire (le futur destinataire)
$requete = $pdo->prepare("
    SELECT annonces.*, users.pseudo, users.email
    FROM annonces
    JOIN users ON users.id = annonces.user_id
    WHERE annonces.id = ?
");
$requete->execute([$annonceId]);
$annonce = $requete->fetch();

// L'annonce existe ?
if (!$annonce) {
    header('Location: /JVL/index.php');
    exit;
}

// On ne peut pas s'écrire à soi-même (sa propre annonce)
if ($annonce['user_id'] == userId()) {
    header('Location: /JVL/annonces/detail.php?id=' . $annonceId);
    exit;
}

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $contenu = trim($_POST['contenu']);

    if ($contenu === '') {
        $erreurs[] = "Le message ne peut pas être vide.";
    } else {
        // Le destinataire est le propriétaire de l'annonce
        $requete = $pdo->prepare("
            INSERT INTO messages (annonce_id, expediteur_id, destinataire_id, contenu)
            VALUES (?, ?, ?, ?)
        ");
        $requete->execute([$annonceId, userId(), $annonce['user_id'], $contenu]);

        // On va voir la messagerie
        header('Location: /JVL/messages/messagerie.php');
        exit;
    }
}

$nomVendeur = $annonce['pseudo'] ?: $annonce['email'];

require_once __DIR__ . '/../includes/header.php';
?>

<div class="form">
    <h1>Contacter le vendeur</h1>
    <p class="texte-doux">À propos de : <strong><?= htmlspecialchars($annonce['titre']) ?></strong></p>
    <p class="texte-doux">Vendeur : <?= htmlspecialchars($nomVendeur) ?></p>

    <?php foreach ($erreurs as $erreur): ?>
        <div class="alerte alerte-erreur"><?= htmlspecialchars($erreur) ?></div>
    <?php endforeach; ?>

    <form method="POST" action="">
        <label>Votre message</label>
        <textarea name="contenu"></textarea>

        <button type="submit" class="btn">Envoyer</button>
        <a class="btn btn-secondaire" href="/JVL/annonces/detail.php?id=<?= $annonceId ?>">Annuler</a>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>