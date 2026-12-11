<?php
require_once __DIR__ . '/config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';

$erreur = '';
$affiches = [];
$jour = $_GET['jour'] ?? null;

if ($jour !== null && $jour !== '1' && $jour !== '2') {
    $erreur = 'Jour inconnu : choisissez le jour 1 ou le jour 2.';
} else {
    foreach ($ateliers as $atelier) {
        if ($jour === null || $atelier['jour'] === $jour) {
            $affiches[] = $atelier;
        }
    }
}

$total = 0;
foreach ($affiches as $atelier) {
    $total += placesRestantes($atelier['capacite'], $atelier['inscrits']);
}

$decouverte = null;
$i = 0;
while ($i < count($affiches) && $decouverte === null) {
    if (placesRestantes($affiches[$i]['capacite'], $affiches[$i]['inscrits']) > 0) {
        $decouverte = $affiches[$i];
    }
    $i++;
}

require PROJECT_ROOT . '/fragments/entete.php';
?>

<nav>
    <a href="<?= BASE_URL ?>index.php">Tous les jours</a>
    <?php for ($j = 1; $j <= 2; $j++) { ?>
        <a href="<?= BASE_URL ?>index.php?jour=<?= $j ?>">Jour <?= $j ?></a>
    <?php } ?>
</nav>

<p><?= $erreur ?></p>

<p><?= 'Ateliers affichés : ' . count($affiches) ?></p>
<p><?= 'Places restantes au total : ' . $total ?></p>

<h2>Atelier à découvrir</h2>
<?php if ($decouverte !== null) { ?>
    <p><?= $decouverte['titre'] ?></p>
<?php } else { ?>
    <p>Aucun atelier disponible dans cette sélection.</p>
<?php } ?>

<h2>Programme</h2>
<ul>
<?php foreach ($affiches as $atelier): ?>
    <li>
        <?= $atelier['titre'] ?>
        <?= ' · Jour ' . $atelier['jour'] ?>
        <?= ' · Places restantes : ' . placesRestantes($atelier['capacite'], $atelier['inscrits']) ?>
        · <a href="<?= BASE_URL ?>ateliers/detail.php?id=<?= $atelier['id'] ?>">Voir la fiche</a>
    </li>
<?php endforeach; ?>
</ul>
<?php include PROJECT_ROOT . '/fragments/pied.php'; ?>