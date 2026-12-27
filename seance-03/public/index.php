<?php


//echo 'Méthode : ' . $_SERVER['REQUEST_METHOD'] . "\n";
//echo 'URI      : ' . $_SERVER['REQUEST_URI'] . "\n";
//echo 'Chemin   : ' . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) . "\n";
//echo 'Requête  : ' . ($_SERVER['QUERY_STRING'] ?? '') . "\n";

  require __DIR__ . '/../src/config.php'; 
  require RACINE . '/src/db.php';
  $routes = require __DIR__ . '/../src/routes.php';
  include __DIR__ . '/../src/router.php'; 
  include __DIR__ . '/../src/helpers.php';
  include __DIR__ . '/../src/actions.php';
  session_start();
	
 	
 register_shutdown_function('log_url');
  
  rediriger_anciennes_adresses(chemin_courant());
  repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);
  
