<?php
require __DIR__ . '/../config/config.php';
require RACINE . '/app/autoload.php';

use App\Models\Equipement;
use App\Models\Pret;

var_dump(count(Equipement::tous()));          // 4
var_dump(count(Equipement::tous('cam')));     // 1
var_dump(count(Equipement::disponibles()));   // 2
var_dump(Equipement::estDisponible(1));       // true
var_dump(Equipement::estDisponible(999));     // false
print_r(Equipement::decompte());
var_dump(count(Pret::deEquipement(1)));       // 2
