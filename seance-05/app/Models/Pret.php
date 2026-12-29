<?php
namespace App\Models;

use App\Core\Database;
use App\Core\Validateur;
use DateTime;
use Throwable;

class Pret
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC'
        );
        $stmt->execute([$id]);
        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
       /* $erreurs = [];
        if ($valeurs['nom_emprunteur'] === '') {
            $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
        }
        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse e-mail n'est pas valide.";
        }
        if (!Equipement::estDisponible($valeurs['id'])) {
            $erreurs[] = 'Choisissez un équipement disponible.';
        }
        if (!self::dateValide($valeurs['date_sortie'])) {
            $erreurs[] = "La date de sortie n'est pas valide.";
        }
        if (!self::dateValide($valeurs['date_retour'])) {
            $erreurs[] = "La date de retour prévu n'est pas valide.";
        } elseif (self::dateValide($valeurs['date_sortie']) && $valeurs['date_retour'] < $valeurs['date_sortie']) {
            $erreurs[] = 'Le retour prévu ne peut pas précéder la sortie.';
        }elseif (self::dateValide($valeurs['date_sortie']) && (new DateTime($valeurs['date_sortie']))->diff(new DateTime($valeurs['date_retour']))->days > 14) {
			$erreurs[] = 'Un prêt ne peut pas dépasser 14 jours.';
		}*/
		
        $v = (new Validateur($valeurs))
            ->obligatoire('nom_emprunteur', "Le nom de l'emprunteur est obligatoire.")
            ->email('email', "L'adresse e-mail n'est pas valide.")
            ->date('date_sortie', "La date de sortie n'est pas valide.")
            ->date('date_retour', "La date de retour prévu n'est pas valide.");
        $erreurs = $v->erreurs();
		
		if (!Equipement::estDisponible($valeurs['id'])) {
			$erreurs[] = 'Choisissez un équipement disponible.';
		}

		
		 if ($v->estValide('date_sortie') && $v->estValide('date_retour')) {
            $sortie = new DateTime($valeurs['date_sortie']);
            $retour = new DateTime($valeurs['date_retour']);
            if ($retour < $sortie) {
                $erreurs[] = 'Le retour prévu ne peut pas précéder la sortie.';
            } elseif ($sortie->diff($retour)->days > 14) {
                $erreurs[] = 'Un prêt ne peut pas dépasser 14 jours.';
            }
        }
        return $erreurs;
    }

    // false si l'équipement n'est plus disponible
    public static function enregistrer(array $valeurs): bool
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();
        try {
            $maj = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
            $maj->execute([$valeurs['id']]);
            if ($maj->rowCount() === 0) {
                $pdo->rollBack();
                return false;
            }
            $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (?, ?, ?, ?, ?, ?)'
            )->execute([
                $valeurs['id'], $valeurs['nom_emprunteur'], $valeurs['email'],
                $valeurs['date_sortie'], $valeurs['date_retour'], $valeurs['rem'] ?: null,
            ]);
            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function dateRetourValide(array $pret, string $date): bool
    {
        return self::dateValide($date) && $date >= $pret['date_sortie'];
    }

    // false si le prêt n'existe pas ou est déjà rendu
    public static function rendre(int $id, string $date): bool
    {
        $pret = self::trouver($id);
        if ($pret === false) {
            return false;
        }

        $pdo = Database::connexion();
        $pdo->beginTransaction();
        try {
            $maj = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ? AND date_retour_effective IS NULL');
            $maj->execute([$date, $id]);
            if ($maj->rowCount() === 0) {
                $pdo->rollBack();
                return false;
            }
            $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?")
                ->execute([$pret['equipement_id']]);
            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    private static function dateValide(string $date): bool
    {
        $d = DateTime::createFromFormat('!Y-m-d', $date);
        return $d !== false && $d->format('Y-m-d') === $date;
    }
}
