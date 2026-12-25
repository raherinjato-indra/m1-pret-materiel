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
    echo 'action_formulaire';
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
