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
    echo 'action_detail, id = ' . $id;
}

function action_accueil(): void
{
    $totaux = connecter()
	  ->query('SELECT etat, COUNT(*) FROM equipements GROUP BY etat')
      ->fetchAll(PDO::FETCH_KEY_PAIR);

    vue('accueil', ['etats' => ETATS, 'totaux' => $totaux], 'Tableau de bord');
}

function action_formulaire(): void
{
    echo 'action_formulaire';
}

function action_enregistrer(): void
{
    echo 'action_formulaire';
}

function action_retour(): void
{
    echo 'action_formulaire';
}