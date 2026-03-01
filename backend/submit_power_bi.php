<?php
// Inclure la connexion à la base de données
include 'connexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Récupération et nettoyage des données
        $filiale = htmlspecialchars(trim($_POST['filiale']));
        $nomPrenom = htmlspecialchars(trim($_POST['nom_prenom']));
        $date = htmlspecialchars(trim($_POST['date']));
        $service = htmlspecialchars(trim($_POST['service']));
        $applications = htmlspecialchars(trim($_POST['applications']));

        // Préparation de la requête SQL
        $sql = "INSERT INTO demandes (type_demande, filiale, nom_prenom, date_demande, service, applications) 
                VALUES ('Power BI', ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        // Liaison des paramètres et exécution
        $stmt->bind_param("sssss", $filiale, $nomPrenom, $date, $service, $applications);

        if ($stmt->execute()) {
            // Redirection avec un message de succès
            header('Location: ../frontend/power_bi.php?message=' . urlencode("Votre demande a été soumise avec succès. Elle est en attente de validation par votre supérieur hiérarchique. Vous recevrez une notification une fois la décision prise. Merci pour votre patience."));
        } else {
            // Redirection avec un message d'erreur
            header('Location: ../frontend/power_bi.php?message=' . urlencode("Erreur lors de la soumission de votre demande."));
        }
    } catch (Exception $e) {
        // Gestion des exceptions
        header('Location: ../frontend/power_bi.php?message=' . urlencode("Erreur : " . $e->getMessage()));
    }
    exit();
}
?>
