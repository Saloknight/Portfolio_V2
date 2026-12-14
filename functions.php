<?php

function e(string $texte): string {
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

function champ(string $nom): string {
    return is_string($_POST[$nom] ?? null) ? trim($_POST[$nom]) : '';
}

// Retourne un message d'erreur, ou '' si tout est bon
function verifier_formulaire(array $f): string {
    if (!hash_equals($_SESSION['token'], champ('token'))) {
        return 'Session expirée, renvoie le formulaire.';
    }
    if (
        $f['nom'] === ''
        || $f['objet'] === ''
        || $f['message'] === ''
        || !filter_var($f['email'], FILTER_VALIDATE_EMAIL)
        || !isset($_POST['consent'])
    ) {
        return 'Remplis tous les champs avec un e-mail valide.';
    }
    if (
        strlen($f['nom']) > 100
        || strlen($f['prenom']) > 100
        || strlen($f['objet']) > 200
        || strlen($f['telephone']) > 30
        || strlen($f['message']) > 3000
    ) {
        return 'Un champ contient trop de caractères.';
    }
    return '';
}

function enregistrer_message(array $f): bool {
    $ligne = json_encode(['date' => date('c')] + $f, JSON_UNESCAPED_UNICODE);
    $dossier = dirname(FICHIER_MESSAGES);
    if (!is_dir($dossier) && !mkdir($dossier, 0755, true)) {
        return false;
    }
    return $ligne !== false
        && file_put_contents(FICHIER_MESSAGES, $ligne . PHP_EOL, FILE_APPEND | LOCK_EX) !== false;
}

// Affiche une page HTML en remplaçant les {{...}}
function afficher_page(string $fichier, array $f, string $retour): void {
    echo strtr(file_get_contents(DOSSIER_PAGES . $fichier), [
        '{{token}}'   => e($_SESSION['token']),
        '{{nom}}'     => e($f['nom']),
        '{{prenom}}'  => e($f['prenom']),
        '{{email}}'   => e($f['email']),
        '{{telephone}}' => e($f['telephone']),
        '{{objet}}'   => e($f['objet']),
        '{{message}}' => e($f['message']),
        '{{retour}}'  => $retour === '' ? '' : '<p class="retour" role="status">' . e($retour) . '</p>',
    ]);
}
