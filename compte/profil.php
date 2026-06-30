<?php
// compte/profil.php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';

// Page réservée aux membres : on oblige la connexion
exigerConnexion();

// Id de l'utilisateur connecté
$idUtilisateur = userId();

// 1) Infos de l'utilisateur
$requete = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$requete->execute([$idUtilisateur]);
$utilisateur = $requete->fetch();

// Nom à afficher : le pseudo, ou l'email s'il n'y a pas de pseudo
$nomAffiche = $utilisateur['pseudo'];
if ($nomAffiche === '' || $nomAffiche === null) {
    $nomAffiche = $utilisateur['email'];
}

// 2) Mes annonces
$requete = $pdo->prepare("SELECT * FROM annonces WHERE user_id = ? ORDER BY date_creation DESC");
$requete->execute([$idUtilisateur]);
$mesAnnonces = $requete->fetchAll();

// 3) Mes favoris
// Le JOIN relie la table favoris à la table annonces
// pour récupérer les annonces que j'ai mises en favori
$requete = $pdo->prepare("
    SELECT annonces.*
    FROM favoris
    JOIN annonces ON annonces.id = favoris.annonce_id
    WHERE favoris.user_id = ?
");
$requete->execute([$idUtilisateur]);
$mesFavoris = $requete->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<h1>Mon compte</h1>
<p class="texte-doux">Connecté en tant que <strong><?= htmlspecialchars($nomAffiche) ?></strong></p>

<!-- MES ANNONCES -->
<div class="section">
    <h2>Mes annonces (<?= count($mesAnnonces) ?>)</h2>

    <?php if (count($mesAnnonces) === 0): ?>
        <p class="texte-doux">Tu n'as pas encore d'annonce.</p>
    <?php else: ?>
        <div class="cards">
            <?php foreach ($mesAnnonces as $annonce): ?>
                <div class="card">
                    <?php if (!empty($annonce['photo'])): ?>
                        <img src="/JVL/uploads/<?= htmlspecialchars($annonce['photo']) ?>" alt="">
                    <?php endif; ?>
                    <div class="card-body">
                        <div class="card-title"><?= htmlspecialchars($annonce['titre']) ?></div>
                        <div class="card-prix"><?= htmlspecialchars($annonce['prix']) ?> €</div>
                        <div class="actions">
                            <a class="btn btn-secondaire" href="/JVL/annonces/modifier.php?id=<?= $annonce['id'] ?>">Modifier</a>
                            <a class="btn btn-danger" href="/JVL/annonces/supprimer.php?id=<?= $annonce['id'] ?>">Supprimer</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- MES FAVORIS -->
<div class="section">
    <h2>Mes favoris (<?= count($mesFavoris) ?>)</h2>

    <?php if (count($mesFavoris) === 0): ?>
        <p class="texte-doux">Tu n'as aucune annonce en favori.</p>
    <?php else: ?>
        <div class="cards">
            <?php foreach ($mesFavoris as $annonce): ?>
                <a class="card" href="/JVL/annonces/detail.php?id=<?= $annonce['id'] ?>">
                    <?php if (!empty($annonce['photo'])): ?>
                        <img src="/JVL/uploads/<?= htmlspecialchars($annonce['photo']) ?>" alt="">
                    <?php endif; ?>
                    <div class="card-body">
                        <div class="card-title"><?= htmlspecialchars($annonce['titre']) ?></div>
                        <div class="card-prix"><?= htmlspecialchars($annonce['prix']) ?> €</div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>