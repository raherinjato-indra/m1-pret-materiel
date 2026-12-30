<?php

const NOM_APPLICATION = "Prêt de matériel";

define('RACINE', dirname(__DIR__));

//defined('DB_FILE') || define('DB_FILE', RACINE . '/data/pret.sqlite');
// le chemin vient de l'environnement (Docker), sinon valeur de la séance 5
defined('DB_FILE') || define('DB_FILE', getenv('DB_FILE') ?: RACINE . '/data/pret.sqlite');
const LOG_FILE = RACINE . '/data/acces.log';



