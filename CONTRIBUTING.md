# Règles de travail

## Branches

- `main` : version stable, celle qu'on montre en démo. On ne pousse jamais directement dessus.
- Une branche par tâche du Kanban, nommée avec son numéro :
  `p1/1.6-ufw`, `p2/2.4-durcir-apache`, `p3/3.1-formulaire`, `docs/journal-seance-1`…

```bash
git checkout main
git pull
git checkout -b p3/3.1-formulaire
# ... travail ...
git add app/
git commit -m "3.1 Formulaire : 7 champs et champs obligatoires"
git push -u origin p3/3.1-formulaire
```

## Relecture (pull request)

1. Ouvrir une pull request vers `main`.
2. La faire relire par le relecteur de la partie (voir README) :
   P1 → Gabriel 2, P2 → Yvon, P3 → Ethan, P5/P6 → Gabriel 1.
3. Le relecteur valide, puis on fusionne.
4. Passer la carte du Kanban dans « À relire » pendant la relecture, puis « Terminé ».

## Messages de commit

Commencer par le numéro de la tâche du Kanban, puis dire ce qui change :

```
1.6 UFW : n'autoriser le 22 que depuis le poste admin
2.3 Apache : redirection 80 vers 443, TLS 1.2 minimum
3.4 Formulaire : requêtes préparées PDO et jeton CSRF
```

## Avant chaque commit

- `git status` : aucun mot de passe, aucune clé privée, aucun `config.php`, aucun CV.
- Les scripts `.sh` doivent rester en fins de ligne LF (géré par `.gitattributes`,
  important pour Yvon sous Windows : un script en CRLF ne s'exécute pas sur Debian).
- Une décision ou un problème rencontré ? Une ligne dans `docs/journal-de-bord.md`.
