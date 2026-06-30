<?php
// compte/connexion.php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';

// Si déjà connecté, on renvoie à l'accueil
if (estConnecte()) {
    header('Location: /JVL/index.php');
    exit;
}

$email   = '';
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // Les deux champs sont-ils remplis ?
    if ($email === '' || $password === '') {
        $erreurs[] = "Merci de remplir l'email et le mot de passe.";
    } else {

        // On cherche l'utilisateur qui a cet email
        $requete = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $requete->execute([$email]);
        $utilisateur = $requete->fetch();

        // Cas 1 : aucun utilisateur trouvé avec cet email
        if (!$utilisateur) {
            $erreurs[] = "Email ou mot de passe incorrect.";
        }
        // Cas 2 : utilisateur trouvé, mais mot de passe faux
        else if (!password_verify($password, $utilisateur['password'])) {
            $erreurs[] = "Email ou mot de passe incorrect.";
        }
        // Sinon : tout est bon, on le connecte
        else {
            $_SESSION['user_id'] = $utilisateur['id'];
            header('Location: /JVL/index.php');
            exit;
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="form">
    <h1>Connexion</h1>

    <?php foreach ($erreurs as $erreur): ?>
        <div class="alerte alerte-erreur"><?= htmlspecialchars($erreur) ?></div>
    <?php endforeach; ?>

    <form method="POST" action="">
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($email) ?>">

        <label>Mot de passe</label>
        <input type="password" name="password">

        <button type="submit" class="btn">Se connecter</button>
    </form>

    <p class="lien-bas">Pas encore de compte ? <a href="/JVL/compte/inscription.php">S'inscrire</a></p>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>