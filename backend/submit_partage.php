<?php
include '../backend/connexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Assainir et récupérer les données du formulaire
    $filiale = isset($_POST['filiale']) ? htmlspecialchars($_POST['filiale']) : '';
    $nom_prenom = isset($_POST['nom_prenom']) ? htmlspecialchars($_POST['nom_prenom']) : '';
    $date = isset($_POST['date']) ? htmlspecialchars($_POST['date']) : '';
    $service = isset($_POST['service']) ? htmlspecialchars($_POST['service']) : '';
    $nom_poste = isset($_POST['nom_poste']) ? htmlspecialchars($_POST['nom_poste']) : '';
    $droit_acces = isset($_POST['droit_acces']) ? htmlspecialchars($_POST['droit_acces']) : '';
    $applications = isset($_POST['applications']) ? htmlspecialchars($_POST['applications']) : '';
    $dossier = isset($_POST['dossier']) ? htmlspecialchars($_POST['dossier']) : '';
    $utilisateurs = isset($_POST['utilisateurs']) ? htmlspecialchars($_POST['utilisateurs']) : '';

    // Vérifier que les champs obligatoires sont remplis
    if (
        empty($filiale) || empty($nom_prenom) || empty($date) || empty($service) ||
        empty($nom_poste) || empty($dossier)
    ) {
        $message = "Erreur : Tous les champs obligatoires doivent être remplis.";
    } else {
        // Requête SQL pour insérer les données
        $sql = "INSERT INTO demandes (
                    type_demande, filiale, nom_prenom, date_demande, service, 
                    nom_poste, droit_acces, applications, dossier, utilisateurs
                ) VALUES ('partage', ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param(
                "sssssssss",
                $filiale, $nom_prenom, $date, $service,
                $nom_poste, $droit_acces, $applications, $dossier, $utilisateurs
            );

            if ($stmt->execute()) {
                header("Location: ../frontend/partage.php?message=" . urlencode("Votre demande a été soumise avec succès. Elle est en attente de validation par votre supérieur hiérarchique. Vous recevrez une notification une fois la décision prise. Merci pour votre patience."));
                exit;
            } else {
                header("Location: ../frontend/partage.php?message=" . urlencode("Erreur lors de l'enregistrement de la demande."));
                exit;
            }
            $stmt->close();
        } else {
            header("Location: ../frontend/partage.php?message=" . urlencode("Erreur de préparation de la requête SQL."));
            exit;
        }
    }

    $conn->close();
} else {
    $message = "Erreur : Méthode non autorisée. Veuillez soumettre le formulaire.";
    header("Location: ../frontend/partage.php?message=" . urlencode($message));
    exit;
}
?>