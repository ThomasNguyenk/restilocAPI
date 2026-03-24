<?php
// Paramètres de connexion MySQL
$host = 'localhost';
$db   = 'restiloc_db';
$user = 'admin_api';
$pass = 'P@ssword123!';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Gestion des erreurs via exceptions
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Retourne des tableaux associatifs par défaut
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Utilise les vraies requêtes préparées du SGBD
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // En production, ne jamais afficher $e->getMessage() (fuite d'infos système)
     die("Erreur de connexion au SGBD.");
}
?>