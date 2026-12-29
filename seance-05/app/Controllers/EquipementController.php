<?php
namespace App\Controllers;

use App\Models\Equipement;
use Flight;
use App\Models\Pret;

class EquipementController
{
    public function liste(): void
    {
        $q    = trim((string) (Flight::request()->query->q ?? ''));
        $etat = trim((string) (Flight::request()->query->etat ?? ''));
        $equipements = Equipement::tous($q);

        if (in_array($etat, Equipement::ETATS, true)) {
            $equipements = array_filter($equipements, fn (array $eq) => $eq['etat'] === $etat);
        }

        afficher('liste', [
            'equipements' => $equipements,
            'etats'       => Equipement::ETATS,
            'q'           => $q,
            'etat'        => $etat,
        ], 'Équipements');
    }

    public function detail(string $id): void
    {
        $id = (int) $id; // Flight transmet les paramètres en texte
        $equipement = Equipement::trouver($id) ?: erreur(404, 'Équipement introuvable.');

        afficher('detail', [
            'equipement' => $equipement,
            'prets'      => Pret::deEquipement($id),
        ], $equipement['designation']);
    }
}
