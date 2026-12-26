<?php
const ETATS = ['Disponible' => 'success', 'Prêté' => 'warning', 'En panne' => 'danger'];

function action_liste(): void
{
	$q = trim($_GET['q'] ?? '');
	$etat = in_array($_GET['etat'] ?? '', array_keys(ETATS), true) ? $_GET['etat'] : '';
	
	$conditions_sql = [];
	$params = [];
	if ($q !== '') {
		$conditions_sql[] = "designation LIKE ? ";
		$params[] = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $q) . '%';
	}

	if ($etat !== '') {
		$conditions_sql[] = 'etat = ?';
		$params[] = $etat;
	}
	
	//SELECT * FROM equipements WHERE designation LIKE ? AND etat = ?
	$sql = 'SELECT * FROM equipements';
	
	if($conditions_sql){
		$sql .= " WHERE " . implode(' AND ', $conditions_sql);
	}


	$stmt = connecter()->prepare($sql . ' ORDER BY reference');
	$stmt->execute($params);
	$equipements = $stmt->fetchAll();
    
	vue('liste', [
        'equipements' => $equipements,
        'etats'       => array_keys(ETATS),
        'q'           => $q,
        'etat'        => $etat,
    ], 'Équipements');
}

function action_detail(int $id): void
{
	$equipement = false;
	$isok = trim($_GET['isok'] ?? '');
	
	$prets= [];
	$preparedStatment = connecter()->prepare('SELECT * FROM equipements WHERE id = ?');
	$preparedStatment->execute([$id]);
	$equipement = $preparedStatment->fetch();
	if ($equipement) {
		$preparedStatment = connecter()->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
		$preparedStatment->execute([$id]);
		$prets = $preparedStatment->fetchAll();
	} else {
		erreur(404, 'Équipement introuvable.');
	}

    
	vue('detail', ['equipement' => $equipement, 'prets' => $prets,'isok'=>$isok], $equipement['designation']);
}

function action_accueil(): void
{
    $list_totaux = connecter()
	  ->query('SELECT etat, COUNT(*) FROM equipements GROUP BY etat')
      ->fetchAll(PDO::FETCH_KEY_PAIR);

    vue('accueil', ['etats' => ETATS, 'totaux' => $list_totaux], 'Tableau de bord');
}
//


function action_formulaire(int $equipement = 0): void
{
	$id             = $equipement;
	$nom_emprunteur = trim($_POST['emprunteur'] ?? '');
	$email          = trim($_POST['email'] ?? '');
    $date_sortie    = $_POST['date_sortie'] ?? '';
    $date_retour    = $_POST['date_retour'] ?? '';
    $rem            = trim($_POST['remarques'] ?? '');
	$erreurs = [];
	$equipements_dispos = connecter()
							->query("SELECT * FROM equipements WHERE etat = 'Disponible'")
							->fetchAll();

   
	vue('formulaire', ['equipements' => $equipements_dispos,  'nom_emprunteur' =>$nom_emprunteur, 'email'=> $email, 'id' =>$id, 'date_sortie' =>  $date_sortie, 'date_retour'=>$date_retour,'erreurs'=>$erreurs, 'rem'=>$rem], 'Nouveau prêt');
}

function action_enregistrer(): void
{

	$saisie = saisie($_POST);
	$erreurs = valider_pret($saisie);

	if($erreurs){
		//! alert mila averila alaina daholo ndray le donnee eto de passena anaty url  le vue('formulaire'....)
		afficher_formulaire($saisie, $erreurs);
		return;
	}
	$pdo = connecter();
	$pdo->beginTransaction();
	//try {
		$maj = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
		$maj->execute([$saisie['id']]);
		if ($maj->rowCount() === 1) {
			$pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)')
				->execute([$saisie['id'], $saisie['nom_emprunteur'], $saisie['email'],
						   $saisie['date_sortie'], $saisie['date_retour'], $saisie['rem'] ?: null,
				          ]);
			$pdo->commit();
			
		}else if($maj->rowCount() === 0){
				$erreurs [] = 'Equipement plus disponible';
				$pdo->rollBack();
				erreur(409, "Cet équipement n'est plus disponible.");
				return;
			}
			
	/*} catch (Throwable $e) {
			$pdo->rollBack();
			erreur(500, "Une erreur s'est produite lors de l'action");
			$isok="";
	}*/

	//echo 'sdq';
    rediriger('/equipements/' . $saisie['id'].'?isok=1');
}

function action_retour(int $id): void
{
	
	$date_retour_effective = $_POST['date_retour_effective'] ?? '';
    $pdo = connecter();//tsy azoko hoe naninoa za no lasa equipement_id fotsiny no nalefako teo aloha, mety efa vizana ngamba
	$stmt = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
	$stmt->execute([$id]);
	$pret = $stmt->fetch() ?: erreur(404, 'Prêt introuvable.');// nafohezina fa lava lotra le teo aloha
	
	//eto za afaka mtest hoe raha efa misy date de retour effective ny etana de efa niverina zany
    if ($pret['date_retour_effective'] !== null) 
	{
        erreur(409, 'Ce prêt est déjà retourné.');
    }
	
	$pdo->beginTransaction();
	try {
		$pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ? AND date_retour_effective IS NULL')
			->execute([$date_retour_effective, $id]);
		//tsy nila le 2 em test tsony fa efa sur eto sauf misy erreur ny transaction sisa
		$pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ? AND etat = 'Prêté'")
			->execute([$pret['equipement_id']]);
		$pdo->commit();

	}catch (Throwable $e) {
		$pdo->rollBack();
		erreur(500, "Une erreur s'est produite lors de l'action");
	}
	 rediriger('/equipements/' . $pret['equipement_id'].'?isok=retour');
}

//////////////////////// UTILITAIRES//////////////////////////////////////// 
function champ(array $source, string $nom): string
{
    $valeur = $source[$nom] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

function saisie(array $source): array
{
    return [
		'id'             => (int) champ($source, 'equipement'),
        'nom_emprunteur' => champ($source, 'emprunteur'),
        'email'          => champ($source, 'email'),
        'date_sortie'    => champ($source, 'date_sortie'),
        'date_retour'    => champ($source, 'date_retour'),
        'rem'            => champ($source, 'remarques'),
    ];
}

function trouver_equipement(int $id): ?array
{
    $requete = connecter()->prepare('SELECT * FROM equipements WHERE id = ?');
    $requete->execute([$id]);
    return $requete->fetch() ?: null;
}

function date_valide(string $date): bool
{
    $d = DateTime::createFromFormat('!Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}

function valider_pret(array $s): array
{
    $erreurs = [];
    if ($s['nom_emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($s['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    $equipement = trouver_equipement($s['id']);
    if ($equipement === null || $equipement['etat'] !== 'Disponible') {
        $erreurs[] = 'Choisissez un équipement disponible.';
    }
    if (!date_valide($s['date_sortie'])) {
        $erreurs[] = "La date de sortie n'est pas valide.";
    }
    if (!date_valide($s['date_retour'])) {
        $erreurs[] = "La date de retour prévu n'est pas valide.";
    } elseif (date_valide($s['date_sortie']) && $s['date_retour'] < $s['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas précéder la sortie.';
    }
    return $erreurs;
}

function afficher_formulaire(array $saisie, array $erreurs): void
{
    $equipements = connecter()
        ->query("SELECT id, designation FROM equipements WHERE etat = 'Disponible' ORDER BY designation")
        ->fetchAll();

    vue('formulaire', $saisie + ['equipements' => $equipements, 'erreurs' => $erreurs], 'Nouveau prêt');
}
