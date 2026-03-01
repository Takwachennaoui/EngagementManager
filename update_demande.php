<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_demande = $_POST['id_demande']; 

    $conn = new mysqli("localhost", "username", "password", "database");
    if ($conn->connect_error) {
        die("Erreur de connexion : " . $conn->connect_error);
    }

    $sql = "UPDATE demandes SET statut = 'en attente SI' WHERE id_demande = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Erreur dans la préparation de la requête : " . $conn->error);
    }

    $stmt->bind_param("i", $id_demande); // L'ID est passé ici

    if ($stmt->execute()) {
        echo "La demande avec ID $id_demande a été mise à jour avec le statut 'en attente SI'.";
    } else {
        echo "Erreur : " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
