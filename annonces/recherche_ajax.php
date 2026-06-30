<?php
// annonces/recherche_ajax.php
// Renvoie uniquement la grille de cartes (sans en-tête ni pied de page).
// Appelé en arrière-plan par le JavaScript pendant que l'utilisateur tape.
require_once __DIR__ . '/../config/database.php';

// On réutilise la même logique de recherche...
require __DIR__ . '/recherche_logique.php';

// ...puis on affiche juste les cartes
require __DIR__ . '/cartes.php';