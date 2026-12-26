

  <main>

    <div class="container px-4 py-5">
      <h2>Équipements</h2>
	  
		<form method="get" action="<?= e(url('/equipements')) ?>" class="input-group d-flex align-items-center gap-3">
	  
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
              <td><a href="<?= e(url('/equipements/' . (int) $eq['id'])) ?>" class="btn btn-outline-primary">Voir</a></td>
            </tr>
		   <?php endforeach; ?>
		 <?php endif; ?>
        </tbody>
      </table>
	</div>
  </main>


