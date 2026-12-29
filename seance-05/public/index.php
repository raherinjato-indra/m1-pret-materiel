<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';

Flight::set('flight.views.path', RACINE . '/app/Views');

session_start(); // message de confirmation

require RACINE . '/config/routes.php';

Flight::set('flight.debug', true);

Flight::start();
