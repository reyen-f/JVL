<?php
// compte/inscription.php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';

// Si l'utilisateur est déjà connecté, on le renvoie à l'accueil
if (estConnecte()) {
    header('Location: /JVL/index.php');
    exit;
}

// Variables vides au départ (pour réafficher le formulaire)
$email   = '';
$pseudo  = '';
$erreurs = [];

// Le formulaire a-t-il été envoyé ?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // On récupère ce que l'utilisateur a tapé
    $email    = trim($_POST['email']);
    $pseudo   = trim($_POST['pseudo']);
    $password = $_POST['password'];

    // L'email est-il rempli ?
    if ($email === '') {
        $erreurs[] = "L'email est obligatoire.";
    }

    // Le mot de passe est-il rempli ?
    if ($password === '') {
        $erreurs[] = "Le mot de passe est obligatoire.";
    }
    // Fait-il au moins 10 caractères ?
    else if (strlen($password) < 10) {
        $erreurs[] = "Le mot de passe doit faire au moins 10 caractères.";
    }

    // L'email est-il déjà utilisé ?
    if (count($erreurs) === 0) {
        $requete = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $requete->execute([$email]);
        $dejaPris = $requete->fetch();

        if ($dejaPris) {
            $erreurs[] = "Cet email est déjà utilisé.";
        }
    }

    // S'il n'y a aucune erreur, on crée le compte
    if (count($erreurs) === 0) {

        // On chiffre le mot de passe avant de l'enregistrer
        $motDePasseChiffre = password_hash($password, PASSWORD_DEFAULT);

        // On insère le nouvel utilisateur
        $requete = $pdo->prepare("INSERT INTO users (email, pseudo, password) VALUES (?, ?, ?)");
        $requete->execute([$email, $pseudo, $motDePasseChiffre]);

        // On le connecte directement (on retient l'id de la ligne créée)
        $_SESSION['user_id'] = $pdo->lastInsertId();

        header('Location: /JVL/index.php');
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="form">
    <h1>Inscription</h1>

    <?php foreach ($erreurs as $erreur): ?>
        <div class="alerte alerte-erreur"><?= htmlspecialchars($erreur) ?></div>
    <?php endforeach; ?>

    <form method="POST" action="">
        <label>Email *</label>
        <input type="email" name="email" value="<?= htmlspecialchars($email) ?>">

        <label>Pseudo (optionnel)</label>
        <input type="text" name="pseudo" value="<?= htmlspecialchars($pseudo) ?>">

        <label>Mot de passe * (10 caractères minimum)</label>
        <input type="password" name="password">

        <button type="submit" class="btn">Créer mon compte</button>
    </form>

    <p class="lien-bas">Déjà un compte ? <a href="/JVL/compte/connexion.php">Se connecter</a></p>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>