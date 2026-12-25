<?php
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