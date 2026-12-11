# TP 1 - Gestion des étudiants (CRUD)

Ce TP permet d'ajouter, de consulter, de modifier et de supprimer des étudiants dans une base MySQL.

## Lancement

1. Démarrer Apache et MySQL avec XAMPP (ou WampServer).
2. Placer le dossier `TP1_CRUD` dans `htdocs` (ou `www` avec WampServer).
3. Ouvrir `http://localhost/phpmyadmin` et importer le fichier `base.sql` depuis l'onglet Importer. Il crée la base `tp1_crud` et la table `etudiants`.
4. Vérifier les paramètres dans `connexion.php` (par défaut : localhost, root, mot de passe vide, pour un serveur local uniquement).
5. Ouvrir `http://localhost/TP1_CRUD/`.

## Fonctionnement

- Remplir le formulaire puis cliquer sur Ajouter. L'étudiant est enregistré et apparaît dans le tableau.
- La recherche filtre les étudiants par nom, prénom, e-mail ou filière.
- Modifier charge les informations de l'étudiant dans le formulaire. Enregistrer sauvegarde les changements.
- Supprimer demande une confirmation avant de retirer l'étudiant.

Les requêtes MySQL passent par PDO avec `prepare()` et `execute()`. Les données affichées sont protégées avec `htmlspecialchars()`.

Le projet est prévu pour un usage local avec PHP 7.4 ou plus récent et l'extension PDO MySQL activée. Il n'y a pas de système de connexion utilisateur.
