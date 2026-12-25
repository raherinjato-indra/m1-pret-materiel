<?php
const ETATS = ['Disponible' => 'success', 'Prêté' => 'warning', 'En panne' => 'danger'];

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
    $totaux = connecter()
	  ->query('SELECT etat, COUNT(*) FROM equipements GROUP BY etat')
      ->fetchAll(PDO::FETCH_KEY_PAIR);

    vue('accueil', ['etats' => ETATS, 'totaux' => $totaux], 'Tableau de bord');
}

function action_formulaire(): void
{
    echo 'action_formulaire';
}

function action_enregistrer(): void
{
    echo 'action_formulaire';
}

function action_retour(): void
{
    echo 'action_formulaire';
}