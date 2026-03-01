<?php
$host = 'localhost';
$dbname = 'gestion_engagements';
$username = 'root'; 
$password = ''; 

try {
    $conn = new mysqli($host, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Erreur de connexion à la base de données : " . $conn->connect_error);
    }
} catch (Exception $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
