<?php

function obtenirProjets()
{
    $chemin = __DIR__ . '/data/projets.json';
    $contenu = file_get_contents($chemin);

    return json_decode($contenu, true);
}
