# Projet RGPD 3A – Plateforme de candidatures MEDICONNECT

Plateforme de dépôt de candidatures pour MEDICONNECT (Lyon) : architecture réseau,
serveur LAMP durci, formulaire sécurisé, droits d'accès, journalisation, PIA et
mise en conformité RGPD.

Responsable de traitement (client) : M. Grospire. Enseignant : M. Fenêtre.

## Équipe

| Membre    | Pilote                                                        | Relit |
|-----------|---------------------------------------------------------------|-------|
| Yvon      | P1 Réseau, script SQL, droits BDD (P4), tableau des données (P6) | P2 |
| Ethan     | P2 LAMP, droits système (P4), audits                          | P3    |
| Gabriel 1 | P3 Formulaire, droits applicatifs (P4), dépôt Git             | P5/P6 |
| Gabriel 2 | P5 PIA, P6 Synthèse, Kanban et journal de bord                | P1    |

## Machines

| Machine           | Support                         | Adresse IP |
|-------------------|---------------------------------|------------|
| Serveur LAMP      | VM Debian 13 sur le PC d'Yvon (pont Wi-Fi) | à compléter |
| Poste admin et RH | PC Linux d'Ethan                | à compléter |
| Poste candidat    | Mac de Gabriel 1                | à compléter |

## Arborescence

```
reseau/   P1 : plan d'adressage, schéma, matrice de flux, règles UFW, tests
lamp/     P2 : configs Apache, PHP, MariaDB, journal d'installation, tests
sql/      Script de création de la base, des tables et des comptes SQL
app/      P3 et P4 : formulaire de candidature et interface RH/admin
  public/   seul dossier servi par Apache (DocumentRoot)
  src/      code PHP non exposé (connexion BDD, rôles, journalisation)
  config/   config.example.php (versionné) ; config.php réel NON versionné
docs/     Journal de bord, captures du Kanban, captures de tests, rapport
```

## Démarrer

```bash
git clone <URL_DU_DEPOT>
cd rgpd-mediconnect
cp app/config/config.example.php app/config/config.php   # puis mettre le vrai mot de passe
```

Les règles de travail (branches, commits, relecture) sont dans [CONTRIBUTING.md](CONTRIBUTING.md).

## Règles de sécurité du dépôt

Ce projet manipule des données personnelles (dont le numéro de sécurité sociale).
Ne jamais versionner :

- de mot de passe, de clé privée (`.key`, `.pem` privé) ou de fichier `config.php` réel ;
- de vraies candidatures, de CV ou d'export de la base ;
- de journaux contenant des adresses IP ou des données de test nominatives.

Les données de test sont fictives. Le `.gitignore` bloque les cas courants, mais
c'est à chacun de vérifier `git status` avant de committer.
