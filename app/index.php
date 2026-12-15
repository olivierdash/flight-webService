<?php
require __DIR__ . '/../vendor/autoload.php';


Flight::route('/', function () {
    echo 'FlightPHP fonctionne !';
});

Flight::register('db', PDO::class, ['sqlite:' . __DIR__ . '/data/app.db']);

require __DIR__ . '/Api/routes.php';


Flight::start();