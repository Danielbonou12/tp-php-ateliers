<?php
require_once __DIR__ . '/../config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';

$envoi = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = $envoi ? ($_POST['id'] ?? '') : ($_GET['id'] ?? '');
$atelier = trouverAtelier($ateliers, $id);
$places = 0;

if ($atelier === null) {
    http_response_code(404);
} else {
    $places = placesRestantes($atelier['capacite'], $atelier['inscrits']);
}




require PROJECT_ROOT . '/fragments/entete.php';

if ($atelier === null) { ?>
    <p>Atelier introuvable.</p>
<?php } elseif ($places === 0) { ?>
    <p>Cet atelier est complet.</p>
<?php } else { ?>
    <h2><?= $atelier['titre'] ?></h2>

       

    <form method="post">
        <input type="hidden" name="id" value="<?= $atelier['id'] ?>">
        <p>Prénom : <input type="text" name="prenom"></p>
        <p>Nombre de places (1 à 3) : <input type="text" name="quantite"></p>
        <button type="submit">Envoyer</button>
    </form>
<?php }

include PROJECT_ROOT . '/fragments/pied.php';