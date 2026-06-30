<?php
// messages/messagerie.php - Consulter et répondre à ses messages
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';

exigerConnexion();

$moi = userId();

// Si on répond à un message (formulaire en bas d'une conversation)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $annonceId      = $_POST['annonce_id'];
    $destinataireId = $_POST['destinataire_id'];
    $contenu        = trim($_POST['contenu']);

    if ($contenu !== '') {
        $requete = $pdo->prepare("
            INSERT INTO messages (annonce_id, expediteur_id, destinataire_id, contenu)
            VALUES (?, ?, ?, ?)
        ");
        $requete->execute([$annonceId, $moi, $destinataireId, $contenu]);
    }

    header('Location: /JVL/messages/messagerie.php');
    exit;
}

// On récupère tous mes messages (envoyés OU reçus)
// On récupère aussi le titre de l'annonce et les noms des deux personnes
$requete = $pdo->prepare("
    SELECT messages.*,
           annonces.titre AS annonce_titre,
           expediteur.pseudo AS exp_pseudo, expediteur.email AS exp_email,
           destinataire.pseudo AS dest_pseudo, destinataire.email AS dest_email
    FROM messages
    JOIN annonces ON annonces.id = messages.annonce_id
    JOIN users AS expediteur ON expediteur.id = messages.expediteur_id
    JOIN users AS destinataire ON destinataire.id = messages.destinataire_id
    WHERE messages.expediteur_id = ? OR messages.destinataire_id = ?
    ORDER BY messages.date_envoi ASC
");
$requete->execute([$moi, $moi]);
$messages = $requete->fetchAll();

// On regroupe les messages par conversation.
// Une conversation = une annonce + l'autre personne.
$conversations = [];

foreach ($messages as $message) {

    // Qui est l'autre personne (pas moi) dans ce message ?
    if ($message['expediteur_id'] == $moi) {
        $autreId  = $message['destinataire_id'];
        $autreNom = $message['dest_pseudo'] ?: $message['dest_email'];
    } else {
        $autreId  = $message['expediteur_id'];
        $autreNom = $message['exp_pseudo'] ?: $message['exp_email'];
    }

    // Clé unique de la conversation
    $cle = $message['annonce_id'] . '-' . $autreId;

    // Première fois qu'on voit cette conversation ? On la crée.
    if (!isset($conversations[$cle])) {
        $conversations[$cle] = [
            'annonce_id'    => $message['annonce_id'],
            'annonce_titre' => $message['annonce_titre'],
            'autre_id'      => $autreId,
            'autre_nom'     => $autreNom,
            'messages'      => []
        ];
    }

    // On ajoute le message à sa conversation
    $conversations[$cle]['messages'][] = $message;
}

require_once __DIR__ . '/../includes/header.php';
?>

<h1>Mes messages</h1>

<?php if (count($conversations) === 0): ?>
    <p class="texte-doux">Tu n'as aucun message pour le moment.</p>
<?php else: ?>

    <?php foreach ($conversations as $conversation): ?>
        <div class="conversation">

            <h2 class="conversation-titre"><?= htmlspecialchars($conversation['annonce_titre']) ?></h2>
            <p class="texte-doux">Avec : <?= htmlspecialchars($conversation['autre_nom']) ?></p>

            <!-- Les messages de la conversation -->
            <?php foreach ($conversation['messages'] as $message): ?>
                <?php if ($message['expediteur_id'] == $moi): ?>
                    <div class="message message-envoye">
                        <?= htmlspecialchars($message['contenu']) ?>
                        <span class="message-date"><?= htmlspecialchars($message['date_envoi']) ?></span>
                    </div>
                <?php else: ?>
                    <div class="message message-recu">
                        <?= htmlspecialchars($message['contenu']) ?>
                        <span class="message-date"><?= htmlspecialchars($message['date_envoi']) ?></span>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>

            <!-- Formulaire de réponse -->
            <form method="POST" action="" class="repondre">
                <input type="hidden" name="annonce_id" value="<?= $conversation['annonce_id'] ?>">
                <input type="hidden" name="destinataire_id" value="<?= $conversation['autre_id'] ?>">
                <input type="text" name="contenu" placeholder="Votre réponse...">
                <button type="submit" class="btn">Envoyer</button>
            </form>

        </div>
    <?php endforeach; ?>

<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>