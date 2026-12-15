<?php
session_start();

$action = $_GET['action'] ?? '';
if ($action === 'deconnexion') {
    session_unset();
    session_destroy();
    header('Location: index.php');
    exit;
}

$erreur = '';
if ($action === 'connexion' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['txtnom'] ?? '';
    $motDePasse = $_POST['txtmdp'] ?? '';
    if (!is_string($nom) || $nom === '' || !is_string($motDePasse) || $motDePasse === '') {
        $erreur = 'Renseignez votre nom d’utilisateur et votre mot de passe.';
    } else {
        try {
            require_once __DIR__.'/include/_inc_parametres.php';
            require_once __DIR__.'/include/_inc_connexion.php';
            $requete = $cnx->prepare('SELECT name, level FROM mrbs_users WHERE name = ? AND password = ?');
            $requete->execute([$nom, md5($motDePasse)]);
            $compte = $requete->fetch(PDO::FETCH_ASSOC);
            $niveaux = [1 => 'user', 2 => 'admin'];

            if ($compte && isset($niveaux[$compte['level']])) {
                session_regenerate_id(true);
                $_SESSION = [
                    'nom' => $compte['name'],
                    'level' => $niveaux[$compte['level']],
                ];
                header('Location: reservations.php');
                exit;
            }
            $erreur = 'Identifiants incorrects ou compte non autorisé.';
        } catch (PDOException $exception) {
            error_log('Connexion MRBS : '.$exception->getMessage());
            http_response_code(503);
            $erreur = 'La connexion est temporairement indisponible.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion · sesame</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <header id="entete">
        <?php if (is_file(__DIR__.'/images/logo.jpg')) { ?>
        <img src="images/logo.jpg" alt="Maison des Ligues">
        <?php } else { ?>
        <h1>Maison des Ligues</h1>
        <?php } ?>
    </header>
    <main id="connexion">
        <h3>Connexion</h3>
        <?php if ($erreur !== '') { ?>
        <p id="erreurCo" role="alert"><?php echo htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php } ?>
        <div id="formConnexion">
            <form action="index.php?action=connexion" method="post">
                <table>
                    <tr>
                        <td><label for="nom">Utilisateur</label></td>
                        <td><input id="nom" type="text" name="txtnom" autocomplete="username" required></td>
                    </tr>
                    <tr>
                        <td><label for="mot-de-passe">Mot de passe</label></td>
                        <td><input id="mot-de-passe" type="password" name="txtmdp" autocomplete="current-password" required></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td><button type="submit">Se connecter</button></td>
                    </tr>
                </table>
            </form>
        </div>
        <?php if (is_file(__DIR__.'/include/fonctionVerifCode.php') && is_file(__DIR__.'/include/Outils.class.php') && is_file(__DIR__.'/include/redirect.php')) { ?>
        <div id="utile">
            <a href="motDePasseOublie.php"><u>Mot de passe oublié</u></a>
        </div>
        <?php } ?>
    </main>
</body>
</html>
