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
