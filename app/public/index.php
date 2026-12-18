<?php

// 3.1 Formulaire de candidature MEDICONNECT
require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/cv.php';

header('Content-Type: text/html; charset=UTF-8');

$erreurs = [];      // liste des messages à afficher au candidat
$succes  = isset($_GET['envoye']);   // page affichée après la redirection qui suit un envoi réussi

// 3.4 Réaffiche la valeur saisie, échappée contre le XSS
function ancienne(string $champ): string
{
    $valeur = $_POST[$champ] ?? '';
    if (!is_string($valeur)) {
        return '';          // ex. nom[]=x envoyé par un attaquant
    }
    return e($valeur);
}

// Ce bloc ne s'exécute que quand le formulaire est envoyé (pas au premier affichage)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 3.4 Jeton CSRF : vérifié avant tout traitement
    if (!csrf_valide()) {
        http_response_code(403);
        $erreurs['csrf'] = "Votre session a expiré. Merci de recharger la page et de réessayer.";
    } else {

        // name du champ => intitulé affiché au candidat
        $obligatoires = [
            'nom'            => 'Nom',
            'prenom'         => 'Prénom',
            'date_naissance' => 'Date de naissance',
            'lieu_naissance' => 'Lieu de naissance',
            'diplome'        => 'Niveau de diplôme',
            'adresse'        => 'Adresse postale',
            'email'          => 'Adresse mail',
            'nir'            => 'Numéro de sécurité sociale',
            'telephone'      => 'Numéro de téléphone',
        ];

        $donnees = [];   // valeurs nettoyées, prêtes pour la base (3.4)

        foreach ($obligatoires as $champ => $libelle) {
            $valeur = $_POST[$champ] ?? '';
            if (!is_string($valeur) || trim($valeur) === '') {
                $erreurs[$champ] = "Le champ « $libelle » est obligatoire.";
            } else {
                $donnees[$champ] = trim($valeur);
            }
        }
        // --- 3.2 Validation des formats ---------------------------------

        // Nom, prénom, lieu de naissance : lettres (accents compris), espace, tiret, apostrophe
        $motif_nom = "/^[\p{L}][\p{L} '\-]{0,99}$/u";
        foreach (['nom' => 'Nom', 'prenom' => 'Prénom', 'lieu_naissance' => 'Lieu de naissance'] as $champ => $libelle) {
            if (isset($donnees[$champ]) && !preg_match($motif_nom, $donnees[$champ])) {
                $erreurs[$champ] = "Le champ « $libelle » ne doit contenir que des lettres, espaces, tirets ou apostrophes.";
            }
        }

        // Date de naissance : date réelle, au format AAAA-MM-JJ, antérieure à aujourd'hui
        if (isset($donnees['date_naissance'])) {
            $date = DateTime::createFromFormat('!Y-m-d', $donnees['date_naissance']);
            if (!$date || $date->format('Y-m-d') !== $donnees['date_naissance']) {
                $erreurs['date_naissance'] = "La date de naissance n'est pas valide.";
            } elseif ($date >= new DateTime('today')) {
                $erreurs['date_naissance'] = "La date de naissance doit être antérieure à aujourd'hui.";
            }
        }

        // Diplôme : liste blanche
        $diplomes = ['bac', 'bac2', 'bac3', 'bac5', 'doctorat'];
        if (isset($donnees['diplome']) && !in_array($donnees['diplome'], $diplomes, true)) {
            $erreurs['diplome'] = "Veuillez choisir un niveau de diplôme dans la liste.";
        }

        // Adresse : lettres, chiffres, espaces et , . ' - /
        if (isset($donnees['adresse']) && !preg_match("/^[\p{L}0-9 ,.'\-\/]{5,255}$/u", $donnees['adresse'])) {
            $erreurs['adresse'] = "L'adresse postale contient des caractères non autorisés.";
        }

        // Mail : fonction de validation intégrée à PHP
        if (isset($donnees['email']) && !filter_var($donnees['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = "L'adresse mail n'est pas valide.";
        }

        // NIR : 15 chiffres, commence par 1 ou 2 (espaces tolérés à la saisie)
        if (isset($donnees['nir'])) {
            $donnees['nir'] = str_replace(' ', '', $donnees['nir']);
            if (!preg_match('/^[12][0-9]{14}$/', $donnees['nir'])) {
                $erreurs['nir'] = "Le numéro de sécurité sociale doit comporter 15 chiffres.";
            }
        }

        // Téléphone : on retire espaces, points, tirets ; puis 0X + 8 chiffres ou +33 + 9 chiffres
        if (isset($donnees['telephone'])) {
            $donnees['telephone'] = preg_replace('/[\s.\-]/', '', $donnees['telephone']);
            if (!preg_match('/^(0[1-9][0-9]{8}|\+33[1-9][0-9]{8})$/', $donnees['telephone'])) {
                $erreurs['telephone'] = "Le numéro de téléphone n'est pas valide.";
            }
        }

        // Le CV arrive dans $_FILES, pas dans $_POST : type réel, taille (voir src/cv.php)
        $erreur_cv = cv_erreur($_FILES['cv'] ?? null);
        if ($erreur_cv !== null) {
            $erreurs['cv'] = $erreur_cv;
        }

        if (empty($erreurs)) {
            // 3.4 Enregistrement en base
            // Requête préparée : la requête SQL et les données voyagent séparément.
            // Une apostrophe ou un « ' OR 1=1 -- » reste une simple donnée, jamais du SQL.
            // On se connecte et on prépare AVANT d'écrire le CV : si la base est injoignable,
            // aucun fichier n'est créé.
            $requete = db()->prepare(
                'INSERT INTO candidatures
                    (nom, prenom, date_naissance, lieu_naissance, diplome, adresse, email, nir, telephone, cv_fichier)
                 VALUES
                    (:nom, :prenom, :date_naissance, :lieu_naissance, :diplome, :adresse, :email, :nir, :telephone, :cv_fichier)'
            );

            $donnees['cv_fichier'] = cv_enregistrer($_FILES['cv']);   // nom aléatoire, hors de public/
            try {
                $requete->execute($donnees);
            } catch (Throwable $e) {
                cv_supprimer($donnees['cv_fichier']);   // pas de CV orphelin si l'insertion échoue
                throw $e;                               // message neutre + journal (bootstrap.php)
            }

            // Post/Redirect/Get : recharger la page ne renvoie pas la candidature une 2e fois
            header('Location: index.php?envoye=1', true, 303);
            exit;
        }
    }   // fin du else CSRF
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Candidature - MEDICONNECT</title>
    <script src="js/validation.js" defer></script>
</head>
<body>
    <h1>Déposer une candidature</h1>
        <?php if ($succes): ?>
        <p>Votre candidature a bien été reçue. Merci.</p>
    <?php endif; ?>

    <?php if (!empty($erreurs)): ?>
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <form method="post" action="index.php" enctype="multipart/form-data" accept-charset="UTF-8">
        <ul id="erreurs-js"></ul>
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <p>Les champs marqués d'un * sont obligatoires.</p>

        <div>
            <label for="nom">Nom *</label>
            <input type="text" id="nom" name="nom" value="<?= ancienne('nom') ?>" required maxlength="100" autocomplete="family-name">

        </div>

        <div>
            <label for="prenom">Prénom *</label>
            <input type="text" id="prenom" name="prenom" value="<?= ancienne('prenom') ?>" required maxlength="100" autocomplete="given-name">

        </div>

        <div>
            <label for="date_naissance">Date de naissance *</label>
            <input type="date" id="date_naissance" name="date_naissance" value="<?= ancienne('date_naissance') ?>" required>

        </div>

         <div>
            <label for="lieu_naissance">Lieu de naissance *</label>
            <input type="text" id="lieu_naissance" name="lieu_naissance" value="<?= ancienne('lieu_naissance') ?>" required maxlength="100">
        </div>

        <!-- Liste fermée : PHP n'aura qu'à vérifier que la valeur fait partie de la liste -->
        <div>
            <label for="diplome">Niveau de diplôme *</label>
            <select id="diplome" name="diplome" required>
                <option value="">-- Choisir --</option>
                <option value="bac" <?= ancienne('diplome') === 'bac' ? 'selected' : '' ?>>Bac</option>
                <option value="bac2" <?= ancienne('diplome') === 'bac2' ? 'selected' : '' ?>>Bac+2</option>
                <option value="bac3" <?= ancienne('diplome') === 'bac3' ? 'selected' : '' ?>>Bac+3</option>
                <option value="bac5" <?= ancienne('diplome') === 'bac5' ? 'selected' : '' ?>>Bac+5</option>
                <option value="doctorat" <?= ancienne('diplome') === 'doctorat' ? 'selected' : '' ?>>Doctorat</option>
            </select>
        </div>

        <div>
            <label for="adresse">Adresse postale *</label>
            <input type="text" id="adresse" name="adresse" value="<?= ancienne('adresse') ?>" required maxlength="255" autocomplete="street-address">
        </div>

        <!-- type="email" : le navigateur vérifie la présence d'un @ (PHP revérifiera) -->
        <div>
            <label for="email">Adresse mail *</label>
            <input type="email" id="email" name="email" value="<?= ancienne('email') ?>" required maxlength="254" autocomplete="email">
        </div>

        <!-- NIR : 15 caractères (13 chiffres + clé de 2). En text et non en number,
             autocomplete off pour que le navigateur ne mémorise pas cette donnée sensible -->
        <div>
            <label for="nir">Numéro de sécurité sociale *</label>
            <input type="text" id="nir" name="nir" required maxlength="15" inputmode="numeric" autocomplete="off">
        </div>

        <div>
            <label for="telephone">Numéro de téléphone *</label>
            <input type="tel" id="telephone" name="telephone" value="<?= ancienne('telephone') ?>" required maxlength="20" autocomplete="tel">
        </div>

        <!-- accept filtre seulement la fenêtre de choix : le vrai contrôle du type se fera en PHP (bonus B3) -->
        <div>
            <label for="cv">CV (PDF) *</label>
            <input type="file" id="cv" name="cv" required accept=".pdf,application/pdf">
            <small>PDF uniquement, 2 Mo maximum.</small>
        </div>
        
        <button type="submit">Envoyer ma candidature</button>
    </form>
</body>
</html>