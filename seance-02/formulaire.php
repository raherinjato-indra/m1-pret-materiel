<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();
$erreurs = [];
$isok="";
$id ="";
$nom_emprunteur= ""; 
$email="";
$rem="";
$date_sortie="";
$date_retour="";
if ($_SERVER['REQUEST_METHOD'] === 'GET'){
	$id     = (int) ($_GET['equipement'] ?? 0);
}else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$id     = (int) ($_POST['equipement'] ?? 0);
    $nom_emprunteur    = trim($_POST['emprunteur'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $date_sortie = $_POST['date_sortie'] ?? '';
    $date_retour = $_POST['date_retour'] ?? '';
    $rem    = trim($_POST['remarques'] ?? '');
	if ($nom_emprunteur === '') $erreurs[] = 'Le nom est obligatoire.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = 'L’e-mail est invalide.';
    if ($id <= 0) $erreurs[] = 'Choisissez un équipement.';
    if ($date_sortie === '') $erreurs[] = 'La date de sortie est obligatoire.';
    if ($date_retour === '') $erreurs[] = 'La date de retour est obligatoire.';
    if ($date_sortie !== '' && $date_retour !== '' && $date_retour < $date_sortie) {
        $erreurs[] = 'Le retour prévu doit être après la date de sortie.';
    }
	if ($date_sortie !== '' && $date_retour !== '' && $date_retour > date('Y-m-d', strtotime($date_sortie . ' +14 days'))) {
		$erreurs[] = 'Un prêt ne peut pas dépasser 14 jours.';
	}
	if($date_retour < $date_sortie){
		$erreur = 'Vérifiez les dates.';
	}
	if(!$erreurs){
		$pdo->beginTransaction();
		try{
			$maj = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
			$maj->execute([$id]);
			if ($maj->rowCount() === 1) {
				$ajout = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
				$ajout->execute([$id, $nom_emprunteur, $email, $date_sortie, $date_retour, $rem ?: null]);
				$pdo->commit();
				header('Location: detail.php?id='.$id.'&isok=1');
				$isok="ok";
			}
			else if($maj->rowCount() === 0){
				$erreurs [] = 'Equipement plus disponible';
			}
		} catch (Throwable $e) {
			$pdo->rollBack();
			$erreurs [] = 'Un probleme s est survenu lors de l insertion.';
			$isok="";
		}
	}
}
$preparedStatment = $pdo->prepare('SELECT * FROM equipements WHERE etat = ?');
$preparedStatment->execute(['Disponible']);
$equipements = $preparedStatment->fetchAll();
?>
 <?php 
  $page_meta_title = "Équipements | Prêt de matériel";
  $pagetitle = 'Nouveau prêt';
  $page = "formulaire.php";
  include __DIR__ . '/inc/header.php'; 
  ?>

  <main>
    <div class="container px-4 py-4">
	<h2>Nouveau prêt</h2>
	<?php if ($isok): ?>
	 <div class="alert alert-success"> 
	    <ul class="mb-0">
          <li>Prêt envoyé</li>
        </ul>
	  </div>
	<?php elseif ($erreurs): ?>
	  <div class="alert alert-danger"> 
	    <ul class="mb-0">
        <?php foreach ($erreurs as $message): ?>
          <li><?= e($message) ?></li>
        <?php endforeach; ?>
        </ul>
	  </div>
	<?php endif; ?>
	
      <form action="#" method="post">
        <div class="mb-3">
          <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
          <input class="form-control" type="text" id="emprunteur" name="emprunteur"  value="<?= e($nom_emprunteur) ?>" required>
        </div>
        <div class="mb-3">
          <label for="email" class="form-label"> E-mail</label>
          <input class="form-control" type="email" id="email" name="email" value="<?= e($email) ?>" required>
        </div>
        <div class="mb-3">
          <label for="equipement" class="form-label">Équipement</label>
          <select class="form-select" id="equipement" name="equipement" required>
            <?php if (empty($equipements)): ?>
				<option value="" selected disabled>Aucun équipement disponible</option>
			<?php else: ?>
				<option value="" selected disabled>Choisir un équipement...</option>
			  <?php foreach ($equipements as $eq): ?>
				<option value="<?= (int) $eq['id'] ?>" <?= (int) $eq['id'] === $id ? 'selected' : '' ?>><?= e($eq['designation']) ?></option>
			  <?php endforeach; ?>
			<?php endif; ?>
          </select>
        </div>
        <div class="row g-3 mb-3">
          <div class="col-12 col-md-6">
            <label for="date_sortie" class="form-label">Date de sortie</label>
            <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?= e($date_sortie) ?>" required>
          </div>
          <div class="col-12 col-md-6">
            <label for="date_retour" class="form-label">Retour prévu</label>
            <input class="form-control" type="date" id="date_retour" name="date_retour" value="<?= e($date_retour) ?>" required>
          </div>
        </div>
        <div class="mb-3">
          <label for="remarques" class="form-label">Remarques</label>
          <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($rem) ?></textarea>
        </div>
			
        <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
      </form>
    </div>
  </main>
  
<?php include __DIR__ . '/inc/footer.php'; ?>
