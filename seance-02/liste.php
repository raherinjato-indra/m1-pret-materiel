<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
?>
 <?php 
  $pagetitle = 'Prêt de matériel';
  $page = "liste.php";
  include __DIR__ . '/inc/header.php'; 
  ?>
  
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
              <td><a href="detail.php?id=<?= (int) $eq['id'] ?>" class="btn btn-outline-primary">Voir</a></td>
            </tr>
		   <?php endforeach; ?>
		 <?php endif; ?>
        </tbody>
      </table>
	</div>
  </main>
<?php include __DIR__ . '/inc/footer.php'; ?>

