<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Méthode non autorisée');
}
require __DIR__ . '/inc/db.php';
 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	 $pretId = filter_input(INPUT_POST, 'pret_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
	 $date_retour_effective = $_POST['date_retour_effective'] ?? '';
	 
	 $pdo = connecter();
	 $stmt = $pdo->prepare('SELECT equipement_id FROM prets WHERE id = ?');
	 $stmt->execute([$pretId ?: 0]);
	 $equipementId = (int) $stmt->fetchColumn();
	if (!$equipementId) {
		http_response_code(404);
		exit('Prêt introuvable');
	}
	$pdo->beginTransaction();
	try {
		$maj = $pdo->prepare('UPDATE prets SET date_retour_effective = ?
                          WHERE id = ? AND date_retour_effective IS NULL');
		$maj->execute([$date_retour_effective, $pretId]);
		if ($maj->rowCount() !== 1) {
			$pdo->rollBack();
			http_response_code(409);
			exit('Ce retour est déjà enregistré');
		}
		$pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ? AND etat = 'Prêté'")->execute([$equipementId]);
		$pdo->commit();
	}catch (Throwable $e) {
    $pdo->rollBack();
    throw $e;
	}
	header('Location: detail.php?id=' . $equipementId . '&isok=retour');
	exit;
 }
 
?>