<?php
include 'connexion.php'; // Connexion à la base de données

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_demande = $_POST['id_demande'];
    $action = $_POST['action'];

    if ($action === 'valider') {
        // Mettre à jour le statut à "en attente DG"
        $sql = "UPDATE demandes SET statut = 'en attente DG', date_validation_chef = NOW() WHERE id_demande = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_demande);

        if ($stmt->execute()) {
            header("Location: ../frontend/validation_chef.php?message=Demande validée, envoyée à la DG&type=success");
        } else {
            header("Location: ../frontend/validation_chef.php?message=Erreur lors de la validation : " . $conn->error . "&type=danger");
        }
        $stmt->close();
    } elseif ($action === 'refuser') {
        // Mettre à jour le statut à "refusé chef"
        $sql = "UPDATE demandes SET statut = 'refusé chef', date_validation_chef = NOW() WHERE id_demande = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_demande);

        if ($stmt->execute()) {
            header("Location: ../frontend/validation_chef.php?message=Demande refusée&type=success");
        } else {
            header("Location: ../frontend/validation_chef.php?message=Erreur lors du refus : " . $conn->error . "&type=danger");
        }
        $stmt->close();
    }
}

$conn->close();
?>
