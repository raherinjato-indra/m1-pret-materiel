<?php
return [
    ['GET',  '#^/$#',                       'action_accueil'],
    ['GET',  '#^/equipements$#',            'action_liste'],
    ['GET',  '#^/equipements/(\d+)$#',      'action_detail'],
    ['GET',  '#^/prets/nouveau$#',          'action_formulaire'],
	['GET',  '#^/prets/nouveau/(\d+)$#',    'action_formulaire'],
    ['POST', '#^/prets/nouveau$#',          'action_enregistrer'],
    ['POST', '#^/prets/(\d+)/retour$#',     'action_retour'],
];
/* pattern  #^/$#'
raha tsy nijery tsara tsy kopy
var_dump(preg_match('#^/equipements/(\d)$#','/equipements/3',$ito));
var_dump(ito);
*/