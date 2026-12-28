<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $q    = $this->requete->get('q');
        $etat = $this->requete->get('etat');
        $equipements = Equipement::tous($q);

        if (in_array($etat, Equipement::ETATS, true)) {
            $equipements = array_filter($equipements, fn (array $eq) => $eq['etat'] === $etat);
        }

        $this->vue('liste', [
            'equipements' => $equipements,
            'etats'       => Equipement::ETATS,
            'q'           => $q,
            'etat'        => $etat,
        ], 'Équipements');
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id) ?: $this->erreur(404, 'Équipement introuvable.');

        $this->vue('detail', [
            'equipement' => $equipement,
            'prets'      => Pret::deEquipement($id),
        ], $equipement['designation']);
    }
}
