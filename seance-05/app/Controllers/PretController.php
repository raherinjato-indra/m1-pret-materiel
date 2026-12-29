<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;

class PretController 
{
    public function formulaire(string $id = '0'): void
    {
        $this->afficher(['id' => (int) $id] + $this->valeurs(), []);
    }

    public function enregistrer(): void
    {
        $valeurs = $this->valeurs();
        $erreurs = Pret::valider($valeurs);
        if ($erreurs) {
            $this->afficher($valeurs, $erreurs);
            return;
        }

        if (!Pret::enregistrer($valeurs)) {
            erreur(409, "Cet équipement n'est plus disponible.");
        }
        confirmer('Prêt enregistré');
        rediriger('/equipements/' . $valeurs['id']);
    }

    public function retour(string $id): void
    {
		$id = (int) $id;
        $pret = Pret::trouver($id) ?: $this->erreur(404, 'Prêt introuvable.');
        if ($pret['date_retour_effective'] !== null) {
            $this->erreur(409, 'Ce prêt est déjà retourné.');
        }

        $date = champ_post('date_retour_effective');
        if (!Pret::dateRetourValide($pret, $date)) {
            $this->erreur(422, 'Date de retour invalide.');
        }

        if (!Pret::rendre($id, $date)) {
            $this->erreur(409, 'Ce prêt est déjà retourné.');
        }
        $this->confirmer('Retour enregistré');
        $this->rediriger('/equipements/' . $pret['equipement_id']);
    }

     private function valeurs(): array
    {
        return [
            'id'             => (int) champ_post('equipement'),
            'nom_emprunteur' => champ_post('emprunteur'),
            'email'          => champ_post('email'),
            'date_sortie'    => champ_post('date_sortie'),
            'date_retour'    => champ_post('date_retour'),
            'rem'            => champ_post('remarques'),
        ];
    }

    private function afficher(array $valeurs, array $erreurs): void
    {
        vue('formulaire', $valeurs + [
            'equipements' => Equipement::disponibles(),
            'erreurs'     => $erreurs,
        ], 'Nouveau prêt');
    }
}
  