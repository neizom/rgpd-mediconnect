<?php
// 3.4 Création d'un compte RH ou admin (mot de passe haché avec password_hash)
// À lancer sur le serveur, en ligne de commande uniquement :
//   php app/scripts/creer_compte.php <login> <rh|admin>
// Le mot de passe est demandé au clavier (jamais en argument : il resterait dans l'historique du shell).

if (PHP_SAPI !== 'cli') {          // inaccessible depuis le web
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../src/db.php';

$login = $argv[1] ?? '';
$role  = $argv[2] ?? '';

if (!preg_match('/^[a-z0-9._-]{3,50}$/', $login) || !in_array($role, ['rh', 'admin'], true)) {
    fwrite(STDERR, "Usage : php creer_compte.php <login> <rh|admin>\n");
    fwrite(STDERR, "Login : 3 à 50 caractères parmi a-z 0-9 . _ -\n");
    exit(1);
}

// Saisie masquée du mot de passe
function demander(string $question): string
{
    echo $question;
    system('stty -echo');
    $reponse = rtrim((string) fgets(STDIN), "\r\n");
    system('stty echo');
    echo "\n";
    return $reponse;
}

$mdp = demander("Mot de passe (12 caractères minimum) : ");
if (mb_strlen($mdp) < 12) {
    fwrite(STDERR, "Mot de passe trop court.\n");
    exit(1);
}
if (demander("Confirmation : ") !== $mdp) {
    fwrite(STDERR, "Les deux saisies sont différentes.\n");
    exit(1);
}

// password_hash : sel aléatoire + algorithme lent (bcrypt par défaut).
// La base ne contient jamais le mot de passe en clair ; on le vérifiera avec password_verify() (tâche 4.3).
$hash = password_hash($mdp, PASSWORD_DEFAULT);

$requete = db()->prepare('INSERT INTO utilisateurs (login, mot_de_passe, role) VALUES (:login, :hash, :role)');
try {
    $requete->execute(['login' => $login, 'hash' => $hash, 'role' => $role]);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {   // contrainte UNIQUE sur login
        fwrite(STDERR, "Ce login existe déjà.\n");
        exit(1);
    }
    throw $e;
}

echo "Compte « $login » ($role) créé.\n";
