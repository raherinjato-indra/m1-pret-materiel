<?php

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function url(string $chemin = '/'): string
{
    return '/' . ltrim($chemin, '/');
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

function dateFr(?string $date): string
{
    return $date ? date('d/m/Y', strtotime($date)) : '';
}

function afficher(string $gabarit, array $donnees, string $titre): void
{
    // le gabarit est placé dans $contenu, puis affiché par la mise en page
    Flight::render($gabarit, $donnees, 'contenu');

    $message_succes = $_SESSION['confirmation'] ?? null;
    unset($_SESSION['confirmation']);

    $chemin = parse_url(Flight::request()->url, PHP_URL_PATH) ?: '/';
    Flight::render('layout', [
        'titre'          => $titre,
        'page'           => $chemin === '/' ? '/' : rtrim($chemin, '/'),
        'message_succes' => $message_succes,
    ]);
}

function champ_post(string $cle): string
{
    $valeur = Flight::request()->data->$cle ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

function confirmer(string $message): void
{
    $_SESSION['confirmation'] = $message;
}

function rediriger(string $chemin): never
{
    Flight::redirect(url($chemin), 303);
    exit;
}

function erreur(int $code, string $message): never
{
    ob_start();
    afficher('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    Flight::halt($code, ob_get_clean());
    exit;
}
