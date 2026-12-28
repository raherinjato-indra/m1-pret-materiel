<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;

class AccueilController extends Controller
{
    public function index(): void
    {
        $etats = [];
        foreach (Equipement::ETATS as $etat) {
            $etats[$etat] = classe_etat($etat);
        }

        $this->vue('accueil', ['etats' => $etats, 'totaux' => Equipement::decompte()], 'Tableau de bord');
    }
}
