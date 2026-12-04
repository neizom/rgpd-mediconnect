<?php

// 3.1 Formulaire de candidature MEDICONNECT
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Candidature - MEDICONNECT</title>
</head>
<body>
    <h1>Déposer une candidature</h1>

    <form method="post" action="index.php" enctype="multipart/form-data">
        <p>Les champs marqués d'un * sont obligatoires.</p>

        <div>
            <label for="nom">Nom *</label>
            <input type="text" id="nom" name="nom" required maxlength="100" autocomplete="family-name">

        </div>

        <div>
            <label for="prenom">Prénom *</label>
            <input type="text" id="prenom" name="prenom" required maxlength="100" autocomplete="given-name">

        </div>

        <div>
            <label for="date_naissance">Date de naissance *</label>
            <input type="date" id="date_naissance" name="date_naissance" required>

        </div>

         <div>
            <label for="lieu_naissance">Lieu de naissance *</label>
            <input type="text" id="lieu_naissance" name="lieu_naissance" required maxlength="100">
        </div>

        <!-- Liste fermée : PHP n'aura qu'à vérifier que la valeur fait partie de la liste -->
        <div>
            <label for="diplome">Niveau de diplôme *</label>
            <select id="diplome" name="diplome" required>
                <option value="">-- Choisir --</option>
                <option value="bac">Bac</option>
                <option value="bac2">Bac+2</option>
                <option value="bac3">Bac+3</option>
                <option value="bac5">Bac+5</option>
                <option value="doctorat">Doctorat</option>
            </select>
        </div>

        <div>
            <label for="adresse">Adresse postale *</label>
            <input type="text" id="adresse" name="adresse" required maxlength="255" autocomplete="street-address">
        </div>

        <!-- type="email" : le navigateur vérifie la présence d'un @ (PHP revérifiera) -->
        <div>
            <label for="email">Adresse mail *</label>
            <input type="email" id="email" name="email" required maxlength="254" autocomplete="email">
        </div>

        <!-- NIR : 15 caractères (13 chiffres + clé de 2). En text et non en number,
             autocomplete off pour que le navigateur ne mémorise pas cette donnée sensible -->
        <div>
            <label for="nir">Numéro de sécurité sociale *</label>
            <input type="text" id="nir" name="nir" required maxlength="15" inputmode="numeric" autocomplete="off">
        </div>

        <div>
            <label for="telephone">Numéro de téléphone *</label>
            <input type="tel" id="telephone" name="telephone" required maxlength="20" autocomplete="tel">
        </div>

        <!-- accept filtre seulement la fenêtre de choix : le vrai contrôle du type se fera en PHP (bonus B3) -->
        <div>
            <label for="cv">CV (PDF) *</label>
            <input type="file" id="cv" name="cv" required accept=".pdf,application/pdf">
        </div>
        
        <button type="submit">Envoyer ma candidature</button>
    </form>
</body>
</html>