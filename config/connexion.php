<?php
/**
 * Fichier de configuration de la connexion a la base de donnees
 * Utilise PDO pour se connecter a MySQL
 */

// Parametres de connexion a la base de donnees
$hote = 'localhost';
$nomBaseDeDonnees = 'site_recettes';
$utilisateurBdd = 'root';
$motDePasseBdd = '';

// Options de configuration PDO
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
];

// Tentative de connexion a la base de donnees
try {
    $pdo = new PDO(
        "mysql:host=$hote;dbname=$nomBaseDeDonnees;charset=utf8",
        $utilisateurBdd,
        $motDePasseBdd,
        $options
    );
} catch (PDOException $e) {
    // En cas d'erreur, afficher un message simple
    die("Erreur de connexion a la base de donnees : " . $e->getMessage());
}
?>
