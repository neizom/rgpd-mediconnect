<?php
// 3.4 Configuration et connexion à la base (PDO)
// Hors de public/ : jamais accessible directement depuis le navigateur.

// Lit app/config/config.php (non versionné, voir config.example.php)
function config(): array
{
    static $config = null;
    if ($config === null) {
        $fichier = __DIR__ . '/../config/config.php';
        if (!is_file($fichier)) {
            throw new RuntimeException('config.php manquant : copier config.example.php en config.php');
        }
        $config = require $fichier;
    }
    return $config;
}

// Une seule connexion par requête, réutilisée partout
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $c = config()['db'];
        $pdo = new PDO($c['dsn'], $c['user'], $c['password'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // une erreur SQL lève une exception (journalisée par bootstrap.php)
            PDO::ATTR_EMULATE_PREPARES   => false,                  // vraies requêtes préparées côté MariaDB
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}
