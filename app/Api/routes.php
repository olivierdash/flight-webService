<?php

use App\Api\V1\CommandeControllerV1;
use App\Api\Reponse;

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
});