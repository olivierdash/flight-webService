<?php
require __DIR__ . '/../vendor/autoload.php';

require __DIR__ . '/api/routes.php';

Flight::route('/', function () {
    echo 'FlightPHP fonctionne !';
});

Flight::start();