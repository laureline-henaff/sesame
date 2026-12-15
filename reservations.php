<?php
session_start();

$nom = $_SESSION['nom'] ?? '';
$niveau = $_SESSION['level'] ?? '';
if (!is_string($nom) || $nom === '' || !in_array($niveau, ['user', 'admin'], true)) {
    header('Location: index.php');
    exit;
}

require_once __DIR__.'/include/reservations.php';

$mesReservations = ($_GET['vue'] ?? '') !== 'toutes';
$vue = $mesReservations ? 'mes' : 'toutes';
$titre = $mesReservations ? 'Vos réservations' : 'Agenda des salles';
if ($mesReservations) {
    header('Cache-Control: private, no-store');
}
$salle = filter_input(INPUT_GET, 'salle', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
$erreur = '';

try {
    require_once __DIR__.'/include/_inc_parametres.php';
    require_once __DIR__.'/include/_inc_connexion.php';

    $fuseau = new DateTimeZone($FUSEAU_RESERVATIONS ?? 'Europe/Paris');
    $jour = jourReservations($_GET['date'] ?? null, $fuseau);
    $salles = sallesMRBS($cnx);
    if (!isset($salles[$salle])) {
        $salle = 0;
    }
    $selection = $salle === 0 ? $salles : [$salle => $salles[$salle]];
    $occupations = occupationsMRBS($cnx, $jour, $selection, $mesReservations ? $nom : null);
} catch (PDOException | DateInvalidTimeZoneException $exception) {
    error_log('Agenda MRBS : '.$exception->getMessage());
    http_response_code(503);
    $erreur = 'L’agenda est temporairement indisponible.';
}

$digicodes = [];
$digicodesDisponibles = true;
if ($erreur === '' && $mesReservations && $occupations) {
    try {
        $digicodes = digicodesDesReservations($cnx, $occupations);
    } catch (PDOException $exception) {
        error_log('Association des digicodes MRBS : '.$exception->getMessage());
        $digicodesDisponibles = false;
    }
}

$echapper = static fn ($valeur): string => htmlspecialchars((string) $valeur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$filtres = '';
if ($erreur === '') {
    $filtres = '&'.http_build_query(['date' => $jour->format('Y-m-d'), 'salle' => $salle]);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $echapper($titre); ?> · sesame</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <main class="reservations">
        <nav class="reservations-nav" aria-label="Navigation principale">
            <a href="reservations.php?vue=mes<?php echo $echapper($filtres); ?>"<?php if ($vue === 'mes') echo ' aria-current="page"'; ?>>Vos réservations</a>
            <a href="reservations.php?vue=toutes<?php echo $echapper($filtres); ?>"<?php if ($vue === 'toutes') echo ' aria-current="page"'; ?>>Agenda des salles</a>
            <?php if (is_file(__DIR__.'/include/fonction_digicode.php') && is_file(__DIR__.'/include/fonctionVerifCode.php')) { ?>
            <a href="digicodes.php">Digicodes</a>
            <?php } ?>
            <?php if ($niveau === 'admin' && is_file(__DIR__.'/include/envoieDemail.php') && is_file(__DIR__.'/include/Outils.class.php') && is_file(__DIR__.'/include/redirect.php')) { ?>
            <a href="envoiMail.php">Envoi d’e-mails</a>
            <?php } ?>
            <a href="index.php?action=deconnexion">Déconnexion</a>
        </nav>

        <h1><?php echo $echapper($titre); ?></h1>
        <?php if ($erreur !== '') { ?>
        <p role="alert"><?php echo $echapper($erreur); ?></p>
        <?php } else { ?>
        <form class="reservations-filtres" action="reservations.php" method="get">
            <input type="hidden" name="vue" value="<?php echo $echapper($vue); ?>">
            <label for="date">Date</label>
            <input id="date" name="date" type="date" value="<?php echo $echapper($jour->format('Y-m-d')); ?>" required>
            <label for="salle">Salle</label>
            <select id="salle" name="salle">
                <option value="0">Toutes les salles</option>
                <?php foreach ($salles as $id => $infos) { ?>
                <option value="<?php echo $echapper($id); ?>"<?php if ($id === $salle) echo ' selected'; ?>><?php echo $echapper($infos['zone'].' · '.$infos['nom']); ?></option>
                <?php } ?>
            </select>
            <button type="submit">Afficher</button>
        </form>

        <?php if (!$salles) { ?>
        <p>Aucune salle disponible dans MRBS.</p>
        <?php } elseif (!$occupations) { ?>
        <p>Aucune réservation pour cette date et cette sélection.</p>
        <?php } else { ?>
        <div class="reservations-table">
            <table>
                <caption>Créneaux du <?php echo $echapper($jour->format('d/m/Y')); ?></caption>
                <thead>
                    <tr>
                        <th scope="col">Zone</th>
                        <th scope="col">Salle</th>
                        <th scope="col">Début</th>
                        <th scope="col">Fin</th>
                        <?php if ($mesReservations) { ?>
                        <th scope="col">Digicode</th>
                        <?php } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($occupations as $occupation) { ?>
                    <tr>
                        <td><?php echo $echapper($occupation['zone']); ?></td>
                        <td><?php echo $echapper($occupation['nom']); ?></td>
                        <td><?php echo $echapper($occupation['debut']->format('d/m/Y H:i')); ?></td>
                        <td><?php echo $echapper($occupation['fin']->format('d/m/Y H:i')); ?></td>
                        <?php if ($mesReservations) {
                            $digicode = $digicodes[$occupation['salle_id']] ?? '';
                        ?>
                        <td>
                            <?php if ($digicode !== '') { ?>
                            <code><?php echo $echapper($digicode); ?></code>
                            <?php } else { ?>
                            <?php echo $digicodesDisponibles ? 'Non renseigné' : 'Indisponible'; ?>
                            <?php } ?>
                        </td>
                        <?php } ?>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <?php } ?>
        <?php } ?>
    </main>
</body>
</html>
