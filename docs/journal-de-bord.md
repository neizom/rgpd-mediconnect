# Journal de bord

Une entrée par décision ou problème, datée, avec son auteur.

| Date       | Auteur    | Type     | Description | Solution retenue |
|------------|-----------|----------|-------------|------------------|
| 2026-11-27 | Gabriel 1 | Décision | Création du dépôt Git (reseau, lamp, sql, app, docs), une branche par tâche, relecture par pull request | — |
| 2026-12-18 | Gabriel 1 | Décision | 3.4 Enregistrement des candidatures avec PDO : requêtes préparées natives (`ATTR_EMULATE_PREPARES` à false), compte SQL `mediconnect_app` à moindre privilège | — |
| 2026-12-18 | Gabriel 1 | Décision | 3.4 / B3 CV : type vérifié sur le contenu (finfo + signature `%PDF-`), 2 Mo max, nom aléatoire de 32 caractères, stocké hors de `public/` dans `app/storage/cv` (droits 0700/0600, ignoré par Git) | — |
| 2026-12-18 | Gabriel 1 | Problème | 3.4 Si la base était injoignable, le CV restait sur le disque (donnée personnelle orpheline) | Connexion et préparation de la requête avant d'écrire le CV ; CV supprimé si l'INSERT échoue |
| 2026-12-18 | Gabriel 1 | Décision | 3.4 Comptes RH/admin créés en ligne de commande (`app/scripts/creer_compte.php`), mot de passe haché avec `password_hash`, saisi masqué, jamais passé en argument | — |
| 2026-12-18 | Gabriel 1 | À prévoir | 3.4 Sur la VM : créer `app/config/config.php` avec le vrai mot de passe de `mediconnect_app`, et donner `app/storage/cv` à `www-data` (Ethan / Yvon) | — |
