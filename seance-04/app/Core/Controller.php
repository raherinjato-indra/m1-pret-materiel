<?php
namespace App\Core;

class Controller
{
    public function __construct(protected Request $requete)
    {
    }
	
	protected function vue(string $gabarit, array $donnees, string $titre): void
    {
        extract($donnees, EXTR_SKIP);
        ob_start();
        require RACINE . '/app/Views/' . $gabarit . '.php';
        $contenu = ob_get_clean();

        $page = $this->requete->chemin();
        $message_succes = $_SESSION['confirmation'] ?? null;
        unset($_SESSION['confirmation']);

        require RACINE . '/app/Views/layout.php';
    }
	
	protected function confirmer(string $message): void
    {
        $_SESSION['confirmation'] = $message;
    }
	
	protected function rediriger(string $chemin): never
    {
        header('Location: ' . url($chemin), true, 303);
        exit;
    }
	
	// public : le erruer 404 sY 405
    public function erreur(int $code, string $message): never
    {
        http_response_code($code);
        $this->vue('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
        exit;
    }

}