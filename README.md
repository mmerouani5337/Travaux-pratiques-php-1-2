# TP 2 - CAPTCHA

Un formulaire de contact avec un CAPTCHA sous forme d'addition aléatoire.

## Lancement

1. Démarrer Apache avec XAMPP ou WampServer.
2. Placer le dossier `TP2_CAPTCHA` dans `htdocs` (ou `www` avec WampServer).
3. Ouvrir `http://localhost/TP2_CAPTCHA/`.

PHP 7.4 ou plus récent est nécessaire. Aucune base de données n'est utilisée.

## Fonctionnement

- Le formulaire affiche deux nombres générés aléatoirement avec `random_int()`.
- Le résultat attendu est conservé côté serveur dans `$_SESSION`.
- Le bouton Autre calcul change le CAPTCHA sans effacer les autres champs.
- Lors de la validation, PHP compare strictement la réponse saisie au résultat attendu. Si elle est incorrecte, un message d'erreur apparaît et un nouveau calcul est généré.
- Si la réponse et les champs sont corrects, un message de confirmation est affiché.

Le formulaire sert à démontrer la vérification CAPTCHA : il n'envoie pas réellement d'e-mail. Ce CAPTCHA arithmétique est un exemple pédagogique, pas une protection anti-robot suffisante pour un site en production.
