<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$equipement = false;
$prets = [];
$isok="";
$isok = trim($_GET['isok'] ?? '');
if($id){
$preparedStatment = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$preparedStatment->execute([$id]);
$equipement = $preparedStatment->fetch();
}
if ($equipement) {
  $preparedStatment = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $preparedStatment->execute([$id]);
    $prets = $preparedStatment->fetchAll();
} else {
    http_response_code(404);
}
function dateFr(string $date): string{
    return date('d/m/Y', strtotime($date));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>detail</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>

  <?php 
  $pagetitle = 'Prêt de matériel';
  $page = $page ?? '';
  include __DIR__ . '/inc/header.php'; 
  ?>
  
  <main class="container px-4 py-5">
	<a href="liste.php" class="d-inline-block mb-3 text-decoration-none">← Retour à la liste</a>
	<h2>Détail</h2>
    <?php if (!$equipement): ?>
      <div class="alert alert-danger" role="alert">Équipement introuvable.</div>
    <?php else: ?>
	  <?php if ($isok): ?>
	    <div class="alert alert-success"> 
	     <ul class="mb-0">
           <li>Prêt envoyé</li>
         </ul>
	    </div>
	  <?php endif; ?>
	<div class="card mb-4">
      <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
          <h1 class="h5 mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
          <span class="badge <?= $equipement['etat']=='Prêté' ? 'text-bg-warning': ($equipement['etat']=='Disponible' ? 'text-bg-success' : ($equipement['etat']=='En panne' ? 'text-bg-danger' : '')) ?>"><?= e($equipement['etat']) ?></span>
        </div>
        <p class="text-body-secondary">Salle B12 · acheté en 2023</p>
		<?php if ($equipement['etat'] === 'Disponible'): ?>
			<a href="liste.html?ref=VP-001" class="btn btn-primary">Emprunter</a>
		<?php endif; ?>	
      </div>
    </div>

	<h2 class="h6">Historique des prêts</h2>
	 <?php if (!$prets): ?>
      <p class="text-secondary">Aucun prêt.</p>
     <?php else: ?>
	  <ul>
	  <?php foreach ($prets as $pret): ?>
        <li>
          <span><?= e($pret['emprunteur']) ?></span>
          <span><?= e(dateFr($pret['date_sortie'])) ?> → <?= e(dateFr($pret['date_retour_prevue'])) ?></span>
		  
		  <span> <?= $pret['date_retour_effective'] ? e('effective le : '.dateFr($pret['date_retour_effective'])) : '' ?></span>
        </li>
       <?php endforeach; ?>
      </ul>
	 <?php endif; ?>
	<?php endif; ?>
  </main>
  <?php include __DIR__ . '/inc/footer.php'; ?>
