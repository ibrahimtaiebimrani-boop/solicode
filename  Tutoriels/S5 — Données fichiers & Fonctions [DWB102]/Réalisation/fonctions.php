<?php

function obtenirCollection()
{
    $chemin = __DIR__ . '/data/collection.json';

    if (!file_exists($chemin)) {
        return [];
    }

    $contenu = file_get_contents($chemin);

    $collection = json_decode($contenu, true);

    if (!is_array($collection)) {
        return [];
    }

    return $collection;
}
