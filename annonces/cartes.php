<?php
// annonces/cartes.php - Affiche la grille de cartes à partir de $annonces
?>
<?php if (count($annonces) === 0): ?>
    <p class="texte-doux">Aucune annonce ne correspond.</p>
<?php else: ?>
    <div class="cards">
        <?php foreach ($annonces as $annonce): ?>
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