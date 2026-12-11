// 3.2 Validation côté client du formulaire de candidature
// Confort pour le candidat uniquement : le serveur (PHP) revérifie tout.

const formulaire = document.querySelector('form');
const zoneErreurs = document.getElementById('erreurs-js');

// Date du jour au format AAAA-MM-JJ (heure locale)
const maintenant = new Date();
const aujourdhui = [
    maintenant.getFullYear(),
    String(maintenant.getMonth() + 1).padStart(2, '0'),
    String(maintenant.getDate()).padStart(2, '0'),
].join('-');

// Le calendrier n'autorise plus les dates futures
document.getElementById('date_naissance').max = aujourdhui;

// Mêmes règles que dans index.php
const motifNom = /^[\p{L}][\p{L} '\-]{0,99}$/u;
const motifAdresse = /^[\p{L}0-9 ,.'\-\/]{5,255}$/u;
const motifNir = /^[12][0-9]{14}$/;
const motifTelephone = /^(0[1-9][0-9]{8}|\+33[1-9][0-9]{8})$/;

function valeur(id) {
    return document.getElementById(id).value.trim();
}

formulaire.addEventListener('submit', function (evenement) {
    const erreurs = [];

    if (!motifNom.test(valeur('nom'))) {
        erreurs.push('Le nom ne doit contenir que des lettres, espaces, tirets ou apostrophes.');
    }
    if (!motifNom.test(valeur('prenom'))) {
        erreurs.push('Le prénom ne doit contenir que des lettres, espaces, tirets ou apostrophes.');
    }
    if (!motifNom.test(valeur('lieu_naissance'))) {
        erreurs.push('Le lieu de naissance ne doit contenir que des lettres, espaces, tirets ou apostrophes.');
    }
    if (valeur('date_naissance') >= aujourdhui) {
        erreurs.push("La date de naissance doit être antérieure à aujourd'hui.");
    }
    if (!motifAdresse.test(valeur('adresse'))) {
        erreurs.push("L'adresse postale contient des caractères non autorisés.");
    }
    if (!motifNir.test(valeur('nir').replace(/ /g, ''))) {
        erreurs.push('Le numéro de sécurité sociale doit comporter 15 chiffres.');
    }
    if (!motifTelephone.test(valeur('telephone').replace(/[\s.\-]/g, ''))) {
        erreurs.push("Le numéro de téléphone n'est pas valide.");
    }

    const cv = document.getElementById('cv').files[0];
    if (cv && cv.type !== 'application/pdf') {
        erreurs.push('Le CV doit être un fichier PDF.');
    }

    // Affichage des erreurs
    zoneErreurs.replaceChildren();          // vide la liste précédente
    for (const message of erreurs) {
        const li = document.createElement('li');
        li.textContent = message;           // textContent, jamais innerHTML
        zoneErreurs.appendChild(li);
    }

    if (erreurs.length > 0) {
        evenement.preventDefault();         // bloque l'envoi
        zoneErreurs.scrollIntoView({ behavior: 'smooth' });
    }
});