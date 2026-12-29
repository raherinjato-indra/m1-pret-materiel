<?php
namespace App\Controllers;

use App\Models\Equipement;

class AccueilController 
{
    public function index(): void
    {
        $etats = [];
        foreach (Equipement::ETATS as $etat) {
            $etats[$etat] = classe_etat($etat);
        }

        vue('accueil', ['etats' => $etats, 'totaux' => Equipement::decompte()], 'Tableau de bord');
    }
}
