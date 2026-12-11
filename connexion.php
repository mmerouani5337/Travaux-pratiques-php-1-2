<?php
$serveur = 'localhost';
$base = 'tp1_crud';
$utilisateur = 'root';
$motDePasse = '';

try {
    $pdo = new PDO("mysql:host=$serveur;dbname=$base;charset=utf8mb4", $utilisateur, $motDePasse);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Connexion impossible. Vérifiez MySQL, la base et le fichier connexion.php.');
}
