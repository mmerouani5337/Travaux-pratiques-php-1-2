<?php
session_start();
require 'connexion.php';

function afficher($valeur) {
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

function texteSaisi($valeur) {
    return is_string($valeur) ? trim($valeur) : '';
}

if (!isset($_SESSION['jeton_crud'])) {
    $_SESSION['jeton_crud'] = bin2hex(random_bytes(16));
}
$jeton = $_SESSION['jeton_crud'];
$message = $_SESSION['message_crud'] ?? '';
unset($_SESSION['message_crud']);
$erreur = '';
$id = 0;
$nom = $prenom = $email = $filiere = '';

// Récupération des données à modifier
if (isset($_GET['modifier'])) {
    $id = filter_var($_GET['modifier'], FILTER_VALIDATE_INT) ?: 0;
    $req = $pdo->prepare('SELECT * FROM etudiants WHERE id = ?');
    $req->execute([$id]);
    $etudiant = $req->fetch();
    if ($etudiant) {
        $nom = $etudiant['nom'];
        $prenom = $etudiant['prenom'];
        $email = $etudiant['email'];
        $filiere = $etudiant['filiere'];
    } else {
        $erreur = 'Étudiant introuvable.';
        $id = 0;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!is_string($_POST['jeton'] ?? null) || !hash_equals($jeton, $_POST['jeton'])) {
        http_response_code(403);
        exit('Formulaire invalide. Rechargez la page.');
    }
    $action = $_POST['action'] ?? '';
    $id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT) ?: 0;

    if ($action === 'supprimer') {
        $req = $pdo->prepare('DELETE FROM etudiants WHERE id = ?');
        $req->execute([$id]);
        $_SESSION['message_crud'] = $req->rowCount() ? 'Étudiant supprimé.' : 'Étudiant introuvable.';
        header('Location: index.php');
        exit;
    }

    if ($action === 'enregistrer') {
        $nom = texteSaisi($_POST['nom'] ?? '');
        $prenom = texteSaisi($_POST['prenom'] ?? '');
        $email = texteSaisi($_POST['email'] ?? '');
        $filiere = texteSaisi($_POST['filiere'] ?? '');

        if ($nom === '' || $prenom === '' || $email === '' || $filiere === '') {
            $erreur = 'Tous les champs sont obligatoires.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreur = 'Adresse e-mail invalide.';
        } elseif (strlen($nom) > 80 || strlen($prenom) > 80 || strlen($email) > 150 || strlen($filiere) > 80) {
            $erreur = 'Un des champs est trop long.';
        } else {
            if ($id > 0) {
                $req = $pdo->prepare('SELECT id FROM etudiants WHERE id = ?');
                $req->execute([$id]);
                if (!$req->fetch()) {
                    $erreur = 'Étudiant introuvable.';
                } else {
                    $req = $pdo->prepare('UPDATE etudiants SET nom = ?, prenom = ?, email = ?, filiere = ? WHERE id = ?');
                    $req->execute([$nom, $prenom, $email, $filiere, $id]);
                    $_SESSION['message_crud'] = 'Étudiant modifié avec succès.';
                }
            } else {
                $req = $pdo->prepare('INSERT INTO etudiants (nom, prenom, email, filiere) VALUES (?, ?, ?, ?)');
                $req->execute([$nom, $prenom, $email, $filiere]);
                $_SESSION['message_crud'] = 'Étudiant ajouté avec succès.';
            }
            if ($erreur === '') {
                header('Location: index.php');
                exit;
            }
        }
    }
}

// Recherche dans la liste des étudiants
$recherche = texteSaisi($_GET['recherche'] ?? '');
$mot = '%' . $recherche . '%';
$req = $pdo->prepare('SELECT * FROM etudiants WHERE nom LIKE ? OR prenom LIKE ? OR email LIKE ? OR filiere LIKE ? ORDER BY nom, prenom');
$req->execute([$mot, $mot, $mot, $mot]);
$etudiants = $req->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des étudiants - TP1</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header><h1>Gestion des étudiants</h1><p>TP 1 - PHP et MySQL</p></header>
<main>
    <?php if ($message !== '') { ?><p class="succes"><?= afficher($message) ?></p><?php } ?>
    <?php if ($erreur !== '') { ?><p class="erreur"><?= afficher($erreur) ?></p><?php } ?>
    <section>
        <h2><?= $id > 0 ? 'Modifier un étudiant' : 'Ajouter un étudiant' ?></h2>
        <form method="post" action="index.php">
            <input type="hidden" name="jeton" value="<?= afficher($jeton) ?>">
            <input type="hidden" name="id" value="<?= afficher($id) ?>">
            <div class="champs">
                <label>Nom<input name="nom" required maxlength="80" value="<?= afficher($nom) ?>"></label>
                <label>Prénom<input name="prenom" required maxlength="80" value="<?= afficher($prenom) ?>"></label>
                <label>E-mail<input type="email" name="email" required maxlength="150" value="<?= afficher($email) ?>"></label>
                <label>Filière<input name="filiere" required maxlength="80" value="<?= afficher($filiere) ?>"></label>
            </div>
            <button name="action" value="enregistrer"><?= $id > 0 ? 'Enregistrer' : 'Ajouter' ?></button>
            <?php if ($id > 0) { ?><a class="annuler" href="index.php">Annuler</a><?php } ?>
        </form>
    </section>
    <section>
        <h2>Liste des étudiants (<?= count($etudiants) ?>)</h2>
        <form method="get" action="index.php" class="recherche">
            <input name="recherche" aria-label="Rechercher" placeholder="Nom, prénom, e-mail ou filière" value="<?= afficher($recherche) ?>">
            <button>Rechercher</button><a class="annuler" href="index.php">Tout afficher</a>
        </form>
        <div class="tableau">
            <table>
                <thead><tr><th>ID</th><th>Nom</th><th>Prénom</th><th>E-mail</th><th>Filière</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($etudiants as $etudiant) { ?>
                    <tr>
                        <td><?= afficher($etudiant['id']) ?></td>
                        <td><?= afficher($etudiant['nom']) ?></td>
                        <td><?= afficher($etudiant['prenom']) ?></td>
                        <td><?= afficher($etudiant['email']) ?></td>
                        <td><?= afficher($etudiant['filiere']) ?></td>
                        <td class="actions">
                            <a class="modifier" href="index.php?modifier=<?= afficher($etudiant['id']) ?>">Modifier</a>
                            <form method="post" action="index.php" onsubmit="return confirm('Voulez-vous supprimer cet étudiant ?');">
                                <input type="hidden" name="id" value="<?= afficher($etudiant['id']) ?>">
                                <input type="hidden" name="jeton" value="<?= afficher($jeton) ?>">
                                <button class="supprimer" name="action" value="supprimer">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
                <?php if (count($etudiants) == 0) { ?><tr><td colspan="6">Aucun étudiant trouvé.</td></tr><?php } ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
