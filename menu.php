<?php
$niveau = $_SESSION['level'] ?? '';
?>
<ul aria-label="Navigation principale">
    <li><a href="reservations.php">Vos réservations</a></li>
    <?php if (is_file(__DIR__.'/include/fonction_digicode.php') && is_file(__DIR__.'/include/fonctionVerifCode.php')) { ?>
    <li><a href="digicodes.php">Digicodes</a></li>
    <?php } ?>
    <?php if ($niveau === 'admin' && is_file(__DIR__.'/include/envoieDemail.php') && is_file(__DIR__.'/include/Outils.class.php') && is_file(__DIR__.'/include/redirect.php')) { ?>
    <li><a href="envoiMail.php">Envoi d’e-mails</a></li>
    <?php } ?>
    <li><a href="index.php?action=deconnexion">Déconnexion</a></li>
</ul>
