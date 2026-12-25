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
function classe_etat()
{
	
}
function url()
{
	
}
function vue($gabarit, $donnees, $titre) 
{
	
}
function rediriger()
{
	
}
function erreur(int $erreurno, string $message )
{
	http_response_code($erreurno);  
    echo e($message);                
    exit;  
}