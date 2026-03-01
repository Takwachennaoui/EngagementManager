<?php
include 'connexion.php'; // Connexion à la base de données

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_demande = $_POST['id_demande'];
    $action = $_POST['action'];

    // Vérification de l'action
    if ($action === 'valider') {
        // Mise à jour du statut pour envoyer au Service Informatique
        $sql = "UPDATE demandes SET statut = 'en attente SI', date_validation_dg = NOW() WHERE id_demande = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_demande);

        if ($stmt->execute()) {
            header("Location: ../frontend/validation_dg.php?message=Demande validée, envoyée au Service Informatique&type=success");
        } else {
            header("Location: ../frontend/validation_dg.php?message=Erreur lors de la validation : " . $conn->error . "&type=danger");
        }
        $stmt->close();
    } elseif ($action === 'refuser') {
        // Refuser la demande
        $sql = "UPDATE demandes SET statut = 'refusé', date_validation_dg = NOW() WHERE id_demande = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_demande);

        if ($stmt->execute()) {
            header("Location: ../frontend/validation_dg.php?message=Demande refusée&type=success");
        } else {
            header("Location: ../frontend/validation_dg.php?message=Erreur lors du refus de la demande : " . $conn->error . "&type=danger");
        }
        $stmt->close();
    }
}

$conn->close();
?>
