# Journal de bord

Une entrée par décision ou problème, datée, avec son auteur.

| Date       | Auteur    | Type     | Description | Solution retenue |
|------------|-----------|----------|-------------|------------------|
| 2026-11-27 | Gabriel 1 | Décision | Création du dépôt Git (reseau, lamp, sql, app, docs), une branche par tâche, relecture par pull request | — |
| 2026-12-04 | Yvon      | Décision | Réseau : partage de connexion du téléphone d'Yvon, 10.195.225.0/24 (254 adresses utilisables) | Suffisant pour le groupe ; passerelle et DNS 10.195.225.237 |
| 2026-12-04 | Yvon      | Problème | Mauvaise adresse IP saisie à l'installation de la VM (adresse du réseau) | Réécriture de /etc/network/interfaces |
| 2026-12-04 | Yvon      | Problème | networking.service en échec, impossible d'installer les paquets | NAT temporaire pour l'installation, puis retour en accès par pont |
| 2026-12-04 | Yvon      | Problème | Pas d'adresse IP en mode pont à domicile | Pont réglé sur la carte active (Ethernet à domicile, Wi-Fi en cours) |
| 2026-12-04 | Yvon      | Décision | Adresses fixes sans DHCP : .201 serveur, .202 Ethan, .203 Gabriel 1, .204 hôte VM, .205 Gabriel 2 | Adresses libres vérifiées avec ip neigh (arp absent de Debian 13) |
| 2026-12-04 | Yvon      | Problème | Le serveur avait deux adresses IPv4 (.201 fixe et .190 DHCP) | Arrêt de dhcpcd et suppression de l'adresse DHCP |
| 2026-12-04 | Yvon      | Problème | Le partage de connexion distribue de l'IPv6 publique : contournement du pare-feu IPv4, exposition à Internet | IPv6 désactivé sur le serveur (sysctl disable_ipv6) |
| 2026-12-11 | Yvon      | Décision | Durcissement UFW : 80 et 443 ouverts, SSH limité au poste admin, sortant bloqué sauf DNS, APT et NTP | Règles appliquées et vérifiées par nmap avant et après |
| 2026-12-11 | Yvon      | Problème | Avec le sortant bloqué, le serveur ne pouvait plus faire de ping | Ping débloqué, pare-feu rechargé |
| 2026-12-11 | Yvon      | Problème | /etc/resolv.conf réécrit par dhcpcd avec un DNS IPv6 | nohook resolv.conf dans dhcpcd.conf, DNS fixe 10.195.225.237 |
| 2026-12-11 | Gabriel 1 | Problème | PR #2 et #3 fusionnées sans relecture préalable | Relecture d'Ethan à faire après coup |
| 2026-12-18 | Gabriel 1 | Décision | 3.4 Enregistrement des candidatures avec PDO : requêtes préparées natives (`ATTR_EMULATE_PREPARES` à false), compte SQL `mediconnect_app` à moindre privilège | — |
| 2026-12-18 | Gabriel 1 | Décision | 3.4 / B3 CV : type vérifié sur le contenu (finfo + signature `%PDF-`), 2 Mo max, nom aléatoire de 32 caractères, stocké hors de `public/` dans `app/storage/cv` (droits 0700/0600, ignoré par Git) | — |
| 2026-12-18 | Gabriel 1 | Problème | 3.4 Si la base était injoignable, le CV restait sur le disque (donnée personnelle orpheline) | Connexion et préparation de la requête avant d'écrire le CV ; CV supprimé si l'INSERT échoue |
| 2026-12-18 | Gabriel 1 | Décision | 3.4 Comptes RH/admin créés en ligne de commande (`app/scripts/creer_compte.php`), mot de passe haché avec `password_hash`, saisi masqué, jamais passé en argument | — |
| 2026-12-18 | Gabriel 1 | À prévoir | 3.4 Sur la VM : créer `app/config/config.php` avec le vrai mot de passe de `mediconnect_app`, et donner `app/storage/cv` à `www-data` (Ethan / Yvon) | — |
| 2026-12-18 | Gabriel 2 | Problème | Relecture P1 : la matrice de flux ne correspondait pas au pare-feu réel (443, SSH depuis .204, ping) | Matrice corrigée par Yvon |
| 2026-12-18 | Gabriel 2 | Problème | Mot de passe de la base visible dans une capture de la fiche Notion 1.7 | Capture à retirer et mot de passe à changer (demandé à Yvon) |
| 2026-12-18 | Gabriel 2 | Décision | Accès SSH : poste admin seul, ou aussi hôte de la VM ? | SSH réservé au poste admin (.202) ; l'hôte passe par la console VirtualBox |
