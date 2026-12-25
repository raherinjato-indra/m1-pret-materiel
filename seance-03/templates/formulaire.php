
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
  
