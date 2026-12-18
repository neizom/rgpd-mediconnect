<?php
// 3.4 / B3 Dépôt sécurisé du CV (PDF)
// - type vérifié côté serveur (contenu réel, pas l'extension ni le type envoyé par le navigateur)
// - taille limitée
// - nom aléatoire (aucune donnée personnelle dans le nom du fichier)
// - stocké hors de public/ : Apache ne peut jamais le servir directement

require_once __DIR__ . '/db.php';

const CV_TAILLE_MAX = 2 * 1024 * 1024;   // 2 Mo

// Dossier de stockage (config.php > cv_dir, sinon app/storage/cv)
function cv_dossier(): string
{
    $dossier = config()['cv_dir'] ?? __DIR__ . '/../storage/cv';
    if (!is_dir($dossier)) {
        mkdir($dossier, 0700, true);     // lisible uniquement par le compte du serveur web
    }
    return $dossier;
}

// Renvoie un message d'erreur pour le candidat, ou null si le fichier est acceptable
function cv_erreur(?array $fichier): ?string
{
    if ($fichier === null || !isset($fichier['error']) || is_array($fichier['error'])) {
        return "Le CV au format PDF est obligatoire.";
    }
    switch ($fichier['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_NO_FILE:
            return "Le CV au format PDF est obligatoire.";
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            return "Le CV ne doit pas dépasser 2 Mo.";
        default:
            return "Le CV n'a pas pu être reçu. Merci de réessayer.";
    }
    if (!is_uploaded_file($fichier['tmp_name'])) {
        return "Le CV n'a pas pu être reçu. Merci de réessayer.";
    }
    if ($fichier['size'] > CV_TAILLE_MAX) {
        return "Le CV ne doit pas dépasser 2 Mo.";
    }
    // Type réel lu dans le contenu du fichier (finfo), plus la signature %PDF-
    $type = (new finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']);
    $debut = file_get_contents($fichier['tmp_name'], false, null, 0, 5);
    if ($type !== 'application/pdf' || $debut !== '%PDF-') {
        return "Le CV doit être un fichier PDF.";
    }
    return null;
}

// Déplace le fichier vers le stockage et renvoie son nom aléatoire (36 caractères)
function cv_enregistrer(array $fichier): string
{
    $nom = bin2hex(random_bytes(16)) . '.pdf';
    $chemin = cv_dossier() . '/' . $nom;
    move_uploaded_file($fichier['tmp_name'], $chemin);
    chmod($chemin, 0600);
    return $nom;
}

// Supprime un CV (ex. si l'enregistrement en base échoue : pas de fichier orphelin)
function cv_supprimer(string $nom): void
{
    if (preg_match('/^[0-9a-f]{32}\.pdf$/', $nom)) {   // jamais de chemin fourni de l'extérieur
        $chemin = cv_dossier() . '/' . $nom;
        if (is_file($chemin)) {
            unlink($chemin);
        }
    }
}
