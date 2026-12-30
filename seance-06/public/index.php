<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';

Flight::set('flight.views.path', RACINE . '/app/Views');

// Filtre : journalise chaque requête
Flight::before('start', function (): void {
    register_shutdown_function(function (): void {
        $ligne = sprintf("%s %s %s %d\n", date('Y-m-d H:i:s'),
            Flight::request()->method, Flight::request()->url, http_response_code());
        file_put_contents(RACINE . '/data/acces.log', $ligne, FILE_APPEND | LOCK_EX);
    });
});

Flight::map('notFound', function (): void {
    if (str_starts_with(Flight::request()->url, '/api/')) {
        Flight::json(['erreur' => 'Ressource introuvable.'], 404);
        return;
    }
    erreur(404, 'Page introuvable.');
});

session_start(); // message de confirmation

require RACINE . '/config/routes.php';

Flight::set('flight.debug', true);

Flight::start();
