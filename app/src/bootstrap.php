<?php
// 3.3 Démarrage commun à toutes les pages
// Hors de public/ : jamais accessible directement depuis le navigateur.

// Ne jamais afficher les erreurs au visiteur, les écrire dans le journal
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

// Toute erreur non prévue : journal détaillé pour l'équipe, message neutre pour le candidat
set_exception_handler(function (Throwable $e) {
    error_log('[MEDICONNECT] ' . get_class($e) . ' : ' . $e->getMessage()
        . ' dans ' . $e->getFile() . ' ligne ' . $e->getLine());

    http_response_code(500);
    echo "<!DOCTYPE html><html lang=\"fr\"><head><meta charset=\"UTF-8\">"
       . "<title>Erreur - MEDICONNECT</title></head><body>"
       . "<h1>Une erreur est survenue</h1>"
       . "<p>Votre candidature n'a pas pu être traitée. Merci de réessayer plus tard.</p>"
       . "</body></html>";
    exit;
});

// Les avertissements PHP (warning, notice) sont transformés en exceptions,
// pour passer eux aussi par le gestionnaire ci-dessus
set_error_handler(function (int $niveau, string $message, string $fichier, int $ligne) {
    throw new ErrorException($message, 0, $niveau, $fichier, $ligne);
});