<?php
session_start();
require __DIR__ . '/config.php';
require __DIR__ . '/functions.php';

$_SESSION['token'] ??= bin2hex(random_bytes(32));

$page = $_GET['page'] ?? 'accueil';
if (!is_string($page) || !isset(PAGES[$page])) {
    http_response_code(404);
    $page = '404';
}

$f = [
    'nom' => '',
    'prenom' => '',
    'email' => '',
    'telephone' => '',
    'objet' => '',
    'message' => '',
];
$retour = '';

if ($page === 'accueil' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (champ('website') !== '') {
        header('Location: index.php?envoye=1#Contact');
        exit;
    }

    $f = [
        'nom' => champ('nom'),
        'prenom' => champ('prenom'),
        'email' => champ('email'),
        'telephone' => champ('telephone'),
        'objet' => champ('objet'),
        'message' => champ('message'),
    ];
    $retour = verifier_formulaire($f);

    if ($retour === '') {
        $sauvegarde = enregistrer_message($f);
        $envoi = envoyer_message($f);

        if ($envoi) {
            // Redirection : évite un double envoi si on actualise
            $uri = basename($_SERVER['PHP_SELF']) === 'index.php'
                ? 'index.php?envoye=1#Contact'
                : '/index.php?envoye=1#Contact';
            header('Location: ' . $uri);
            exit;
        }
        $retour = $sauvegarde
            ? "Le message est enregistré, mais l'e-mail n'a pas pu être envoyé."
            : "Le message n'a pas pu être enregistré ni envoyé.";
    }
} elseif (isset($_GET['envoye'])) {
    $retour = 'Merci, ton message est envoyé.';
}

afficher_page(PAGES[$page] ?? '404.html', $f, $retour);