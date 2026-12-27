<?php

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function chemin_courant(): string
{
	/* pour /sdqs/ et /qsdsq
		$_SERVER['REQUEST_URI'] -> /sdqs/?fsdsd=qsd ou  /sdqs?fsdsd=qsd
		parse_url -> /sdqs/  puis rtrim -> /sdqs
		parse_url -> /qsdsq  puis rtrim -> /qsdsq
    */
	$chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function classe_etat(string $etat): string
{
	return match ($etat) {
        'Disponible' => 'success',
        'Prêté'      => 'warning',
        'En panne'   => 'danger',
        default      => 'secondary',
    };
}

function url(string $chemin = '/'): string
{
	
	/* 
	xxx.php lasa miova /uuu/int/
	 raha '' de tokon hoe / ny resultat
	      esss  -> /esss
		  /esss -> /esss
		  du coup inverse le rtrim zany no mila ataoko
		  du coup afaka manao anzao na zao ny olona any am appel
		  url('toto'); na url('toto') samy mamoka /toto
	*/
	return  '/' . ltrim($chemin, '/');
}

/*tache maka ny donnees rehetra de atsipy anaty template/gabarit */
function vue($gabarit, $donnees, $titre) : void
{
	extract($donnees, EXTR_SKIP);
    ob_start();
    require RACINE . '/templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();

    $page = chemin_courant();
	
	// il faut qu'il ne s'affiche qu'une fois et le message sera appelable depuis le .php par $message_succes
    $message_succes = $_SESSION['confirmationMessage'] ?? null;
    unset($_SESSION['confirmationMessage']);
	// il faut qu'il ne s'affiche qu'une fois
	
    require RACINE . '/templates/layout.php';
}

function setConfirmationMessage(string $message): void
{
    $_SESSION['confirmationMessage'] = $message;
}


function rediriger($chemin, int $code = 303) : void
{
	// 301 (Moved Permanently), 302 (Found), 303 (See Other), 304 (Not Modified).et 307 (Temporary Redirect) 
	header('Location: ' . url($chemin), true, $code);
    exit;
}

function erreur(int $erreurno, string $message )
{
	http_response_code($erreurno);
	
    vue('erreur', ['code' => $erreurno, 'message' => $message], 'Erreur ' . $erreurno);               
    exit;  
}

function dateFr($date): string{
	if($date)
		return date('d/m/Y', strtotime($date));
	return '';
}

function log_url(): void{
  $urlog = sprintf(
        "%s %s %s %d\n",
        date('Y-m-d H:i:s'),                                // date
        $_SERVER['REQUEST_METHOD'],                         // méthode
        parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH),   // chemin
        http_response_code()                                // code de réponse
   );
   //var_dump($urlog);
   file_put_contents(LOG_FILE, $urlog , FILE_APPEND | LOCK_EX);
}

function rediriger_anciennes_adresses(string $chemin): void
{
    if ($chemin === '/liste.php') {
        $requete = http_build_query($_GET);
        rediriger('/equipements' . ($requete === '' ? '' : '?' . $requete), 301);
    }
	
	// details.php?equipement=1 na ?id=1
    $id = $_GET['id'] ?? '';
	$equipement = $_GET['equipement'] ?? '';
    if ($chemin === '/detail.php') {
		if(is_string($id) && ctype_digit($id))
			rediriger('/equipements/' . $id, 301);
    }
}