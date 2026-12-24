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
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="La liste des equipement dispo.">
  <title>Équipements | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
  <header class="navbar navbar-expand-md navbar-dark bd-navbar bg-dark">
    <nav class="container-xxl flex-wrap flex-md-nowrap">
	  <h1 class="navbar-brand"><a class="navbar-brand p-0 me-2" href="#">Nouveau prêt</a></h1>
	  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#myNavbar" aria-controls="bdNavbar" aria-expanded="false" aria-label="Toggle navigation">
	    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" class="bi" fill="currentColor" viewBox="0 0 16 16">
		  <path fill-rule="evenodd" d="M2.5 11.5A.5.5 0 0 1 3 11h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4A.5.5 0 0 1 3 7h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4A.5.5 0 0 1 3 3h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z"></path>
		</svg>
      </button>
      <div class="collapse navbar-collapse" id="myNavbar">
        <ul class="navbar-nav me-auto mb-2 mb-xl-0">
		  <li class="nav-item col-6 col-md-auto"><a class="nav-link p-2" href="index.php">Accueil</a></li>
		  <li class="nav-item col-6 col-md-auto"><a class="nav-link p-2" href="liste.php">Équipements</a></li>
		  <li class="nav-item col-6 col-md-auto"><a class="nav-link p-2 active" href="formulaire.php">Nouveau prêt</a></li>
		</ul>
	  </div>
	</nav>
  </header>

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
  
  <button type="button" id="theme-toggle" class="btn btn-primary rounded-pill shadow position-fixed bottom-0 end-0 m-3 z-3">Mode sombre</button>
  <footer class="border-top mt-5">
	<div class="container px-4 py-4 text-center">
		<p class="small text-secondary mb-0">© 2026 ITUniversity</p>
	</div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById('theme-toggle').addEventListener('click', (event) => {
	  const actuel = document.documentElement.getAttribute('data-bs-theme');
	  const suivant = actuel === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-bs-theme', suivant);
      event.currentTarget.textContent = suivant === 'dark' ? 'Mode clair' : 'Mode sombre';
    });
  </script>
</body>
</html>