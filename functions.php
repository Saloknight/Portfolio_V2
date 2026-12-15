<?php

function e(string $texte): string {
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

function champ(string $nom): string {
    return is_string($_POST[$nom] ?? null) ? trim($_POST[$nom]) : '';
}

function env_var(string $key): string {
    $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
    return is_string($value) ? trim($value) : '';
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

function envoyer_message(array $f): bool {
    if (
        ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST'
        || $f['message'] === ''
        || !filter_var($f['email'], FILTER_VALIDATE_EMAIL)
    ) {
        return false;
    }

    $user = env_var('SMTP_USER');
    $pass = env_var('SMTP_PASS') ?: env_var('SMTP_PASSWORD');
    if ($user === '' || $pass === '') {
        error_log('sendmsg: SMTP_USER ou SMTP_PASS vide');
        return false;
    }

    $autoload = __DIR__ . '/vendor/autoload.php';
    if (!is_file($autoload)) {
        error_log('sendmsg: PHPMailer absent; vendor/autoload.php introuvable');
        return false;
    }
    require_once $autoload;

    if (!class_exists(\PHPMailer\PHPMailer\PHPMailer::class)) {
        error_log('sendmsg: classe PHPMailer indisponible');
        return false;
    }

    $h = static function (string $value): string {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    };

    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'mail.infomaniak.com';
        $mail->SMTPAuth = true;
        $mail->Username = $user;
        $mail->Password = $pass;
        $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->CharSet = 'UTF-8';
        $mail->Timeout = 15;

        $mail->setFrom($user, 'Portfolio');
        $mail->addAddress(MAIL_DESTINATAIRE);
        $mail->addReplyTo($f['email'], trim($f['prenom'] . ' ' . $f['nom']));
        $mail->isHTML(true);
        $objet = function_exists('mb_substr')
            ? mb_substr($f['objet'] ?: 'Nouveau message', 0, 100, 'UTF-8')
            : substr($f['objet'] ?: 'Nouveau message', 0, 100);
        $mail->Subject = 'Portfolio : ' . $objet;
        $mail->Body =
            '<h1>Message envoyé depuis la page Contact du Portfolio</h1>' .
            '<p><b>Nom :</b> ' . $h($f['nom']) . '<br>' .
            '<b>Prénom :</b> ' . $h($f['prenom']) . '<br>' .
            '<b>Email :</b> ' . $h($f['email']) . '<br>' .
            '<b>Téléphone :</b> ' . $h($f['telephone']) . '<br>' .
            '<b>Objet :</b> ' . $h($f['objet']) . '</p>' .
            '<p><b>Message :</b><br>' . nl2br($h($f['message'])) . '</p>';
        $mail->AltBody =
            "Nom : {$f['nom']}\nPrénom : {$f['prenom']}\nEmail : {$f['email']}\n"
            . "Téléphone : {$f['telephone']}\nObjet : {$f['objet']}\n\n{$f['message']}";

        $mail->send();
        return true;
    } catch (\Throwable $e) {
        error_log('Mail error: ' . ($mail->ErrorInfo ?: $e->getMessage()));
        return false;
    }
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
