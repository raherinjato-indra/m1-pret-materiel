<?php

use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

return [
    ['GET',  '/',                   [AccueilController::class, 'index']],
    ['GET',  '/equipements',        [EquipementController::class, 'liste']],
    ['GET',  '/equipements/{id}',   [EquipementController::class, 'detail']],
    ['GET',  '/prets/nouveau',      [PretController::class, 'formulaire']],
    ['GET',  '/prets/nouveau/{id}', [PretController::class, 'formulaire']],
    ['POST', '/prets/nouveau',      [PretController::class, 'enregistrer']],
    ['POST', '/prets/{id}/retour',  [PretController::class, 'retour']],
];
