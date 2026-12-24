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

  <header class="navbar navbar-expand-md navbar-dark bd-navbar bg-dark">
    <nav class="container-xxl flex-wrap flex-md-nowrap">
	  <h1 class="navbar-brand"><a class="navbar-brand p-0 me-2" href="#">Prêt de matériel</a></h1>
	  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#myNavbar" aria-controls="bdNavbar" aria-expanded="false" aria-label="Toggle navigation">
	    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" class="bi" fill="currentColor" viewBox="0 0 16 16">
		  <path fill-rule="evenodd" d="M2.5 11.5A.5.5 0 0 1 3 11h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4A.5.5 0 0 1 3 7h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4A.5.5 0 0 1 3 3h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z"></path>
		</svg>
      </button>
      <div class="collapse navbar-collapse" id="myNavbar">
        <ul class="navbar-nav me-auto mb-2 mb-xl-0">
		  <li class="nav-item col-6 col-md-auto"><a class="nav-link p-2" href="index.html">Accueil</a></li>
		  <li class="nav-item col-6 col-md-auto"><a class="nav-link p-2 active" href="liste.html">Équipements</a></li>
		  <li class="nav-item col-6 col-md-auto"><a class="nav-link p-2" href="formulaire.html">Nouveau prêt</a></li>
		</ul>
	  </div>
	</nav>	
  </header>
  <main class="container px-4 py-5">
	<a href="liste.php" class="d-inline-block mb-3 text-decoration-none">← Retour à la liste</a>
	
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
