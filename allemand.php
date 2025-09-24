<?php
// ------------------------------------------------------------
// Affichage HTML des conjugaisons allemandes depuis $verben
// ------------------------------------------------------------

global $verben;
require_once("verbe-allemand.php");

function h($s)
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

// Génération du tableau de personnes
$personKeys = ["ich", "du", "er_sie_es", "wir", "ihr", "sie_Sie"];
$persons = array_combine(
        array_map(function ($key) {
            return $key;
        }, $personKeys),
        $personKeys
);

// Rendu d'un tableau de formes pour un temps donné
function renderConjTable(string $title, array $forms, array $persons, ?string $auxiliaire = null, ?string $participe = null, ?string $infinitif = null): void
{
    echo '<section class="tense">';

    if ($infinitif) {
        echo '<p class="verb"><h2>' . h($infinitif) . '</h2></p>';
    }
    $metaParts = [];
    if ($auxiliaire) {
        $metaParts[] = '<strong>Auxiliaire :</strong> ' . h($auxiliaire);
    }
    if ($participe) {
        $metaParts[] = '<strong>Participe passé :</strong> ' . h($participe);
    }
    if (!empty($metaParts)) {
        echo '<p class="meta">' . implode(' &middot; ', $metaParts) . '</p>';
    }

    echo '<h3>' . h($title) . '</h3>';

    echo '<table class="conj">';
    foreach ($forms as $person_key => $form) {
        echo '<tr><th scope="row">' . h($persons[$person_key]) . '</th><td><article class="verb">' . h($form) . '</article></td></tr>';
    }
    echo '</table>';
    echo '</section>';
}



?><!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Conjugaisons allemandes</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="allemand.css">
</head>
<body>
<header><h1>Conjugaisons allemandes — Présent, Prétérit, Perfekt</h1></header>
<main>
    <?php
    //boucle foreach sur $verben
    foreach ($verben as $verb => $conjugaisons) {
        $infinitif = $conjugaisons['infinitif'] ?? null;
        $present = $conjugaisons['present'] ?? null;
        $preterit = $conjugaisons['passe_simple'] ?? null;
        $passecompose = $conjugaisons['passe_compose'] ?? null;
        $auxiliaire = $conjugaisons['auxiliaire'] ?? null;
        $participe = $conjugaisons['participe_passe'] ?? null;

        if (!$infinitif) continue; // on passe au suivant si pas d'infinitif

        echo '<article>';
        $meta = [];

        if ($present) renderConjTable('Présent (Präsens)', $present, $persons, $auxiliaire, $participe, $infinitif);
        if ($preterit) renderConjTable('Prétérit (Präteritum)', $preterit, $persons, $auxiliaire, $participe, $infinitif);
        if ($passecompose) renderConjTable('Passé composé (Perfekt)', $passecompose, $persons, $auxiliaire, $participe, $infinitif);

        echo '</article>';
    }
    //fin boucle
    ?>
</main>
</body>
</html>