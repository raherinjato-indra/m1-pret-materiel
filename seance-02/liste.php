<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
?>
<?php 
$pagetitle = 'Équipements';
$page = "liste.php";
include __DIR__ . '/inc/header.php'; 
 ?>
<?php 
$q = trim($_GET['q'] ?? '');
$etats = ['Disponible', 'Prêté', 'En panne'];
$etat = in_array($_GET['etat'] ?? '', $etats, true) ? $_GET['etat'] : '';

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

$stmt = $pdo->prepare($sql . ' ORDER BY reference');
$stmt->execute($params);
$equipements = $stmt->fetchAll();
?>

  <main>

    <div class="container px-4 py-5">
      <h2>Équipements</h2>
	  
		<form method="get" action="liste.php" class="input-group d-flex align-items-center gap-3">
	  
		  <input type="search" name="q" class="form-control" placeholder="Désignation" value="<?= e($q) ?>">
	    
		<select name="etat" class="form-select" aria-label="État">
          <option value="">Tous les états</option>
		  <?php foreach ($etats as $choix): ?>
		  <option value="<?= e($choix) ?>" <?= $choix === $etat ? 'selected' : '' ?>><?= e($choix) ?></option>
		  <?php endforeach; ?>
		</select>
		 <button class="btn btn-primary">Rechercher</button>
	  </form>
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

