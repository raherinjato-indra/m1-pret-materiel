<?php
namespace App\Controllers;

use App\Models\Equipement;
use Flight;

class ApiController
{
    public function liste(): void
    {
        Flight::json(Equipement::tous());
    }

    public function detail(string $id): void
    {
        $equipement = Equipement::trouver((int) $id);

        if ($equipement === false) {
            Flight::json(['erreur' => 'Équipement introuvable.'], 404);
            return;
        }

        Flight::json($equipement);
    }
}
