<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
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
  
  <main>
  
    <div class="container px-4 py-5">
      <h2>Équipements</h2>
      <table class="table table-responsive table-striped">
        <thead>
          <tr>
            <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
          </tr>
        </thead>
        <tbody>
		 <?php if (empty($equipements)): ?>
          <tr>
            <td colspan="4" class="text-center text-secondary">Aucun équipement</td>
          </tr>
         <?php else: ?>
		  <?php foreach ($equipements as $eq): ?>
            <tr>
              <td><?= e($eq['reference']) ?></td><td><?= e($eq['designation']) ?></td><td><span class="badge <?= $eq['etat']=='Prêté' ? 'bg-warning': ($eq['etat']=='Disponible' ? 'bg-success' : ($eq['etat']=='En panne' ? 'bg-danger' : '')) ?>"><?= e($eq['etat']) ?></span></td>
              <td><a href="liste.php?id=<?= (int) $eq['id'] ?>" class="btn btn-outline-primary">Voir</a></td>
            </tr>
		   <?php endforeach; ?>
		 <?php endif; ?>
        </tbody>
      </table>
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
