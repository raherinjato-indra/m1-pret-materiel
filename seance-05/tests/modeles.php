<?php

// 1. base temporaire, définie AVANT la configuration
$base_test = tempnam(sys_get_temp_dir(), 'pret_testa');
define('DB_FILE', $base_test);

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;


// 2. création de la base
Database::connexion()->exec(file_get_contents(RACINE . '/schema.sql'));

// 3. fonction de vérification
$echecs = 0;
function verifier(bool $condition, string $message): void
{
    global $echecs;
    if (!$condition) {
        $echecs++;
    }
    echo ($condition ? 'OK    ' : 'ÉCHEC ') . $message . PHP_EOL;
}

// 4. comportements
verifier(count(Equipement::tous()) === 4, 'tous() sans recherche');
verifier(count(Equipement::tous('cam')) === 1, 'tous() avec recherche');
verifier(Equipement::trouver(1) !== false, 'trouver() un identifiant existant');
verifier(Equipement::trouver(999) === false, 'trouver() un identifiant inexistant');
verifier(count(Equipement::disponibles()) === 2, 'disponibles()');

$valeurs = [
    'id'             => 1,
    'nom_emprunteur' => 'Test',
    'email'          => 'test@example.com',
    'date_sortie'    => '2027-01-10',
    'date_retour'    => '2027-01-12',
    'rem'            => '',
];
verifier(Pret::valider($valeurs) === [], 'valider() un cas valide');
verifier(Pret::valider(['email' => 'invalide'] + $valeurs) !== [], 'valider() un e-mail invalide');
verifier(Pret::valider(['id' => 2] + $valeurs) !== [], 'valider() un équipement déjà prêté');

verifier(Pret::enregistrer($valeurs), 'enregistrer() un prêt');
verifier(Equipement::trouver(1)['etat'] === 'Prêté', "l'équipement passe à « Prêté »");

$pret = Pret::deEquipement(1)[0];   // le plus récent
verifier(Pret::rendre($pret['id'], '2027-01-11'), 'rendre() le prêt');
verifier(Equipement::trouver(1)['etat'] === 'Disponible', "l'équipement revient à « Disponible »");

register_shutdown_function(function () use ($base_test): void {
    Database::fermer();
    if (is_file($base_test)) {
        unlink($base_test);
    }
});

// 5. code de sortie
echo PHP_EOL . "Échecs : $echecs" . PHP_EOL;
exit($echecs > 0 ? 1 : 0);