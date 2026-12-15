<?php
// public/index.php
require __DIR__ . '/../vendor/autoload.php';

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});
Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::set('flight.models.path', __DIR__ . '/../app/models');

require __DIR__ . '/util.php';
Flight::route('/', function () {
    Util::page('home', ['titre' => 'Accueil']);
});

Flight::set('flight.debug', true);

Flight::start();