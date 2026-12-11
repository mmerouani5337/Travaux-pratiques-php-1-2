<?php
session_start();

function nouveauCaptcha() {
    // Éviter de redonner le même calcul lors du rafraîchissement
    $ancien = $_SESSION['tp2_calcul'] ?? [];
    do {
        $a = random_int(1, 9);
        $b = random_int(1, 9);
    } while ($ancien && $a + $b === $ancien[0] + $ancien[1]);
    $_SESSION['tp2_calcul'] = [$a, $b];
    $_SESSION['tp2_reponse'] = (string) ($a + $b);
}

function afficher($valeur) {
    return htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8');
}

function texteSaisi($valeur) {
    return is_string($valeur) ? trim($valeur) : '';
}

$nom = $email = $texte = $erreur = '';
$succes = $_SESSION['tp2_succes'] ?? '';
unset($_SESSION['tp2_succes']);

if (!isset($_SESSION['tp2_calcul'], $_SESSION['tp2_reponse'])) {
    nouveauCaptcha();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = texteSaisi($_POST['nom'] ?? '');
    $email = texteSaisi($_POST['email'] ?? '');
    $texte = texteSaisi($_POST['message'] ?? '');
    $reponse = $_POST['captcha'] ?? '';

    if (isset($_POST['rafraichir'])) {
        nouveauCaptcha();
    } else {
        // La réponse attendue reste dans la session, pas dans le HTML.
        if ($reponse !== $_SESSION['tp2_reponse']) {
            $erreur = 'CAPTCHA incorrect. Essayez le nouveau calcul.';
        } elseif ($nom === '' || $texte === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($nom) > 100 || strlen($email) > 150 || strlen($texte) > 2000) {
            $erreur = 'Veuillez remplir correctement tous les champs.';
        } else {
            $_SESSION['tp2_succes'] = 'Merci ' . $nom . ', votre formulaire a été validé.';
            nouveauCaptcha();
            header('Location: index.php');
            exit;
        }
        // Chaque tentative est suivie d'un nouveau calcul.
        nouveauCaptcha();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire CAPTCHA - TP2</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <p class="tp">TP 2 - PHP</p>
    <h1>Formulaire de contact</h1>
    <p class="intro">Complétez le formulaire et résolvez le calcul avant de valider.</p>
    <?php if ($erreur !== '') { ?><p class="erreur"><?= afficher($erreur) ?></p><?php } ?>
    <?php if ($succes !== '') { ?><p class="succes"><?= afficher($succes) ?></p><?php } ?>
    <form method="post" action="index.php">
        <label for="nom">Nom</label>
        <input id="nom" name="nom" required maxlength="100" value="<?= afficher($nom) ?>">
        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" required maxlength="150" value="<?= afficher($email) ?>">
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="4" required maxlength="2000"><?= afficher($texte) ?></textarea>
        <div class="verification">
            <label for="captcha">Vérification anti-robot</label>
            <div class="ligne">
                <span class="calcul"><?= $_SESSION['tp2_calcul'][0] ?> + <?= $_SESSION['tp2_calcul'][1] ?> = ?</span>
                <button class="rafraichir" type="submit" name="rafraichir" value="1" formnovalidate>Autre calcul</button>
            </div>
            <input id="captcha" name="captcha" inputmode="numeric" autocomplete="off" required placeholder="Votre réponse">
        </div>
        <button class="valider" type="submit" name="valider" value="1">Valider</button>
    </form>
</main>
</body>
</html>
