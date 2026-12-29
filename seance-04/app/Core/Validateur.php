<?php
namespace App\Core;

use DateTime;

class Validateur
{
	//le ho afficherna anaty html
    private array $erreurs = [];
	//ny regle de natao anaty  $invalides daholo ze invalide rehetra ex $invalides['nom_emprunteur']
    private array $invalides = [];

    public function __construct(private array $valeurs)
    {
    }
	
	/* champ_obligatoire c à d champ non '' */
    public function champ_obligatoire(string $champ, string $message): self
    {
        return $this->regle($champ, trim((string) ($this->valeurs[$champ] ?? '')) !== '', $message);
    }

	/* champ_email c à d FILTER_VALIDATE_EMAIL '' */
    public function champ_email(string $champ, string $message): self
    {
        $valeur = $this->valeurs[$champ] ?? '';
        return $this->regle($champ, filter_var($valeur, FILTER_VALIDATE_EMAIL) !== false, $message);
    }

    // format attendu : AAAA-MM-JJ
    public function champ_date(string $champ, string $message): self
    {
        $valeur = (string) ($this->valeurs[$champ] ?? '');
        $date = DateTime::createFromFormat('!Y-m-d', $valeur);
        return $this->regle($champ, $date !== false && $date->format('Y-m-d') === $valeur, $message);
    }

    public function estValide(string $champ): bool
    {
        return !isset($this->invalides[$champ]);
    }

		
    public function erreurs(): array
    {
        return $this->erreurs;
    }
	
	// mettre ex $invalides['nom_emprunteur'] = true si champ ''
    private function regle(string $champ, bool $respectee, string $message): self
    {
        if (!$respectee) {
            $this->erreurs[] = $message;
            $this->invalides[$champ] = true;
        }
        return $this;
    }
}
