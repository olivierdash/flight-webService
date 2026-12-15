<?php

use App\Api\V1\CommandeControllerV1;
use App\Api\Reponse;
use App\Api\v1\CommandeControllerV1 as V1CommandeControllerV1;

Flight::map('notFound', function () {
    if (str_starts_with(Flight::request()->url, '/api')) {
        Reponse::erreur('Route introuvable', 404);
    } else {
        Flight::halt(404, 'Page introuvable');
    }
});

Flight::group('/api/v1', function () {
    Flight::route('GET /commandes',     [CommandeControllerV1::class, 'lister']);
    Flight::route('GET /commandes/@id', [CommandeControllerV1::class, 'lire']);
    Flight::route('POST /commandes', [CommandeControllerV1::class, 'creer']);
    Flight::route('PUT /commandes/@id', [CommandeControllerV1::class, 'modifier']);
    Flight::route('DELETE /commandes/@id', [CommandeControllerV1::class, 'supprimer']);
});
