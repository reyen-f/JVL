<?php
// annonces/detail.php - Voir le détail d'une annonce
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';

$id = $_GET['id'];

// Annonce + auteur + plateforme + genre
$requete = $pdo->prepare("
    SELECT annonces.*,
           users.pseudo,
           users.email,
           plateformes.nom AS plateforme,
           genres.nom AS genre
    FROM annonces
    JOIN users ON users.id = annonces.user_id
    LEFT JOIN plateformes ON plateformes.id = annonces.plateforme_id
    LEFT JOIN genres ON genres.id = annonces.genre_id
    WHERE annonces.id = ?
");
$requete->execute([$id]);
$annonce = $requete->fetch();

if (!$annonce) {
    header('Location: /JVL/index.php');
    exit;
}

// Est-ce que cette annonce est dans MES favoris ?
$estFavori = false;
if (estConnecte()) {
    $requete = $pdo->prepare("SELECT id FROM favoris WHERE user_id = ? AND annonce_id = ?");
    $requete->execute([userId(), $id]);
    if ($requete->fetch()) {
        $estFavori = true;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="detail">
    <?php if (!empty($annonce['photo'])): ?>
        <img class="detail-photo" src="/JVL/uploads/<?= htmlspecialchars($annonce['photo']) ?>" alt="">
    <?php endif; ?>

    <h1><?= htmlspecialchars($annonce['titre']) ?></h1>
    <p class="card-prix"><?= htmlspecialchars($annonce['prix']) ?> €</p>

    <p class="texte-doux">Plateforme : <?= htmlspecialchars($annonce['plateforme']) ?></p>
    <p class="texte-doux">Genre : <?= htmlspecialchars($annonce['genre']) ?></p>

    <div class="section">
        <h2>Description</h2>
        <p><?= nl2br(htmlspecialchars($annonce['description'])) ?></p>
    </div>

    <p class="texte-doux">
        Vendeur : <?= htmlspecialchars($annonce['pseudo'] ?: $annonce['email']) ?>
    </p>

    <!-- Boutons : seulement si connecté ET que ce n'est pas ma propre annonce -->
    <?php if (estConnecte() && userId() != $annonce['user_id']): ?>

        <div class="actions">
            <?php if ($estFavori): ?>
                <a class="btn btn-secondaire" href="/JVL/annonces/favoris.php?id=<?= $annonce['id'] ?>">★ Retirer des favoris</a>
            <?php else: ?>
                <a class="btn btn-secondaire" href="/JVL/annonces/favoris.php?id=<?= $annonce['id'] ?>">☆ Ajouter aux favoris</a>
            <?php endif; ?>

            <a class="btn" href="/JVL/messages/envoyer.php?annonce_id=<?= $annonce['id'] ?>">Contacter le vendeur</a>
        </div>

    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>