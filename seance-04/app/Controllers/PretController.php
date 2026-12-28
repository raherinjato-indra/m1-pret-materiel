<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(int $id = 0): void
    {
        $this->afficher(['id' => $id] + $this->valeurs(), []);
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
            $this->erreur(409, "Cet équipement n'est plus disponible.");
        }
        $this->confirmer('Prêt enregistré');
        $this->rediriger('/equipements/' . $valeurs['id']);
    }

    public function retour(int $id): void
    {
        $pret = Pret::trouver($id) ?: $this->erreur(404, 'Prêt introuvable.');
        if ($pret['date_retour_effective'] !== null) {
            $this->erreur(409, 'Ce prêt est déjà retourné.');
        }

        $date = $this->requete->post('date_retour_effective');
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
            'id'             => (int) $this->requete->post('equipement'),
            'nom_emprunteur' => $this->requete->post('emprunteur'),
            'email'          => $this->requete->post('email'),
            'date_sortie'    => $this->requete->post('date_sortie'),
            'date_retour'    => $this->requete->post('date_retour'),
            'rem'            => $this->requete->post('remarques'),
        ];
    }

    private function afficher(array $valeurs, array $erreurs): void
    {
        $this->vue('formulaire', $valeurs + [
            'equipements' => Equipement::disponibles(),
            'erreurs'     => $erreurs,
        ], 'Nouveau prêt');
    }
}
  