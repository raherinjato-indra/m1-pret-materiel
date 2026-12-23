<?php
echo "PHP " . PHP_VERSION . " fonctionne" . PHP_EOL;

$pdo = new PDO('sqlite::memory:');
$pdo->exec('CREATE TABLE essai (id INTEGER PRIMARY KEY, nom TEXT)');
$pdo->exec("INSERT INTO essai (nom) VALUES ('Aina')");
$ligne = $pdo->query('SELECT nom FROM essai')->fetch(PDO::FETCH_ASSOC);
echo "SQLite OK : " . $ligne['nom'] . PHP_EOL;
