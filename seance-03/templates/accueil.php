<main class="container py-4">
  <h1 class="h2 mb-3">Tableau de bord</h1>
    <div class="row g-3">
	<?php foreach ($etats as $key => $couleur): ?>
	  <div class="col-12 col-md-4">
		 <div class="card text-center border-<?= $couleur ?>">
		   <div class="card-body">
		     <p class="display-5 mb-1"><?=$key ?> <?= (int) ($totaux[$key] ?? 0) ?></p>
		   </div>
		 </div>
	  </div>
	<?php endforeach; ?>
  </div>
</main>

