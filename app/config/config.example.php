<?php
// Modèle de configuration. Copier en config.php (non versionné) et remplir.
// cp app/config/config.example.php app/config/config.php

return [
    'db' => [
        'dsn'      => 'mysql:host=127.0.0.1;dbname=mediconnect;charset=utf8mb4',
        'user'     => 'mediconnect_app',
        'password' => 'A_REMPLACER',
    ],
    // Dossier des CV : hors de public/, jamais servi par Apache (créé automatiquement, droits 0700)
    'cv_dir' => __DIR__ . '/../storage/cv',
    // Adresse IP du poste admin : seule autorisée sur l'interface d'administration
    'admin_ip' => 'A_COMPLETER',
];
