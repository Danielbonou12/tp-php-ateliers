<?php
require_once __DIR__ . '/../config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';

$id = $_GET['id'] ?? '';
$atelier = trouverAtelier($ateliers, $id);



require PROJECT_ROOT . '/fragments/entete.php';

if ($atelier === null) { ?>
    <p>Atelier introuvable.</p>
<?php } else {
    $places = placesRestantes($atelier['capacite'], $atelier['inscrits']); ?>
    <h2><?= $atelier['titre'] ?></h2>
    <ul>
        <li><?= 'Jour : ' . $atelier['jour'] ?></li>
        <li><?= 'Capacité : ' . $atelier['capacite'] ?></li>
        <li><?= 'Inscrits : ' . $atelier['inscrits'] ?></li>
        <li><?= 'Places restantes : ' . $places ?></li>
        <li><?= 'Statut : ' . statut($places) ?></li>
    </ul>
    <?php if ($places > 0) { ?>
        <a href="<?= BASE_URL ?>ateliers/participation.php?id=<?= $atelier['id'] ?>">Demander à participer</a>
    <?php }
}

include PROJECT_ROOT . '/fragments/pied.php';