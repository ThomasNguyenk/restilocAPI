<?php
// Autoriser l'accès depuis n'importe quelle source et définir le format JSON
header("Access-Control-Allow-Origin: *");
header('Content-Type: application/json; charset=utf-8');

// Désactiver l'affichage des erreurs HTML pour ne pas casser le JSON
ini_set('display_errors', 0);

try {
    // --- CONFIGURATION À MODIFIER ---
    $host = 'localhost';
    $dbname = 'bacàsable'; // <--- METS LE NOM DE TA BASE DE DONNÉES ICI
    $user = 'root';
    $pass = ''; // Vide par défaut sur WAMP/XAMPP

    // Connexion à la base de données
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Vérifier si l'ID expert est présent dans l'URL
    if (!isset($_GET['idExpert'])) {
        throw new Exception("L'identifiant de l'expert est manquant.");
    }

    $idExpert = (int)$_GET['idExpert'];

    // Requête SQL (Assure-toi que les noms de colonnes sont identiques à ta table)
    $sql = "SELECT idMission, heureDebut, ville, immatriculation, nomGarage
            FROM mission
            WHERE idExpert = :id";

    $stmt = $db->prepare($sql);
    $stmt->execute(['id' => $idExpert]);

    $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Envoyer les données
    echo json_encode($resultats);

} catch (Exception $e) {
    // En cas d'erreur, on renvoie un code 500 avec le détail
    http_response_code(500);
    echo json_encode([
        "erreur" => "Erreur Serveur",
        "message" => $e->getMessage()
    ]);
}
?>