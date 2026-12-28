<?php
namespace App\Core;

class Router
{
    public function __construct(private array $routes)
    {
    }
	
	private function construire_motif(string $route): string
	{
		return '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>\d+)', $route) . '$#';
	}
	
	/*repartir('GET','/equipements/3', le_array_ao_routes.php) mmoiva total lasa request*/
	public function repartir(Request $requete): void
	{
		$chemin_connu = false;

		foreach ($this->routes as [$methode_route, $route, [$classe, $action] ]) {
			//$trouve ny valeur retour n preg_match eto le maka anle 3
			if (preg_match($this->construire_motif($route), $requete->chemin(), $trouve) !== 1) {
				continue;
			}
			$chemin_connu = true;

			if ($methode_route !== $requete->methode()) {
				continue;
			}
		
			$parametres = array_filter($trouve, 'is_string', ARRAY_FILTER_USE_KEY);
		
			//array_shift($trouve);
			//...  le tableau array(2) { [0]=> string(14) "/equipements/3" [1]=> string(1) "3" } lasa $action(array(2) { [0]=> int(0) [1]=> int(3) }) 
			// action ['GET',  '#^/equipements/(\d)$#',      'action_detail'] ---> action_detail ---> action_detail(3)
			(new $classe($requete))->$action(...array_map('intval', $parametres));
			return;
		}
		$controleur = new Controller($requete);
		if ($chemin_connu) {
			 $controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');
		}
		 $controleur->erreur(404, 'Page introuvable.');
	}

}