<?php
function action_liste(): void
{
    echo 'action_liste';
}

function action_detail(int $id): void
{
    echo 'action_detail, id = ' . $id;
}

function action_accueil(): void
{
    echo 'action_accueil';
}

function action_formulaire(): void
{
    echo 'action_formulaire';
}