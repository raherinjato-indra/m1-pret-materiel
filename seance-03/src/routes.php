<?php
return [
    ['GET',  '/',                       'action_accueil'],
    ['GET',  '/equipements',            'action_liste'],
    ['GET',  '/equipements/{id}',      'action_detail'],
    ['GET',  '/prets/nouveau',          'action_formulaire'],
	['GET',  '/prets/nouveau/{id}',    'action_formulaire'],
    ['POST', '/prets/nouveau',          'action_enregistrer'],
    ['POST', '/prets/{id}/retour',     'action_retour'],
];
