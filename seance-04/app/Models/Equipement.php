<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Equipement
{
	public const ETATS = ['Disponible', 'Prêté', 'En panne'];
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();;
    }
	public static function tous(string $recherche = ''): array
    {
		$sql = 'SELECT * FROM equipements';
        $params = [];

        if ($recherche !== '') {
            $sql .= " WHERE designation LIKE :recherche ESCAPE '!'";
            $motif = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $recherche);
            $params[':recherche'] = '%' . $motif . '%';
        }

        $stmt = Database::connexion()->prepare($sql . ' ORDER BY reference');
        $stmt->execute($params);
        return $stmt->fetchAll();
	}
    public static function disponibles(): array
    {
		return Database::connexion()
            ->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")
            ->fetchAll();
	}
	public static function estDisponible(int $id): bool
    {
		$equipement = self::trouver($id);
        return $equipement !== false && $equipement['etat'] === 'Disponible';
	}
	 public static function decompte(): array
    {
		 return Database::connexion()
            ->query('SELECT etat, COUNT(*) FROM equipements GROUP BY etat')
            ->fetchAll(PDO::FETCH_KEY_PAIR);
	}
}
