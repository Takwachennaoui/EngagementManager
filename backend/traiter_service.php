<?php
// Inclure la connexion à la base de données
include '../backend/connexion.php'; // Assurez-vous que le chemin est correct

// Vérifier si l'ID de la demande est passé via POST
if (isset($_POST['id_demande'])) {
    $id_demande = $_POST['id_demande'];

    // Récupérer les informations de la demande avant de la supprimer
    $sql_select = "SELECT * FROM demandes WHERE id_demande = ?";
    $stmt_select = $conn->prepare($sql_select);
    $stmt_select->bind_param("i", $id_demande);
    $stmt_select->execute();
    $result = $stmt_select->get_result();
    $demande = $result->fetch_assoc();

    if ($demande) {
        // Vérifier si les données de la demande sont valides
        if (!empty($demande['type_demande']) && !empty($demande['nom_prenom'])) {
            // Insérer la demande dans la table demandes_traitees
            $sql_insert = "INSERT INTO demandes_traitees (id_demande, nom_prenom, type_demande, details, date_validation_dg)
                           VALUES (?, ?, ?, ?, ?)";
            $stmt_insert = $conn->prepare($sql_insert);
            $stmt_insert->bind_param("issss", $demande['id_demande'], $demande['nom_prenom'], $demande['type_demande'], $demande['details'], $demande['date_validation_dg']);

            if ($stmt_insert->execute()) {
                // Si l'insertion réussie, mettre à jour le statut de la demande
                $sql_update = "UPDATE demandes SET statut = 'traitée' WHERE id_demande = ?";
                $stmt_update = $conn->prepare($sql_update);
                $stmt_update->bind_param("i", $id_demande);

                if ($stmt_update->execute()) {
                    // Redirection avec un message de succès
                    header("Location: ../frontend/traitement_service.php?message=Demande%20traitée%20et%20enregistrée%20avec%20succès&type=success");
                    exit(); // Terminer l'exécution après la redirection
                } else {
                    // Message d'erreur si la mise à jour échoue
                    header("Location: ../frontend/traitement_service.php?message=Erreur%20de%20mise%20à%20jour%20de%20la%20demande&type=danger");
                    exit();
                }
            } else {
                // Message d'erreur si l'insertion échoue
                header("Location: ../frontend/traitement_service.php?message=Erreur%20d'insertion%20dans%20demandes_traitees&type=danger");
                exit();
            }
        } else {
            // Supprimer la demande si les données sont incomplètes
            $sql_delete = "DELETE FROM demandes WHERE id_demande = ?";
            $stmt_delete = $conn->prepare($sql_delete);
            $stmt_delete->bind_param("i", $id_demande);

            if ($stmt_delete->execute()) {
                // Redirection avec un message indiquant que la demande a été supprimée
                header("Location: ../frontend/traitement_service.php?message=Demande%20supprimée%20en%20raison%20de%20données%20incomplètes&type=warning");
                exit(); // Terminer l'exécution après la redirection
            } else {
                // Message d'erreur si la suppression échoue
                header("Location: ../frontend/traitement_service.php?message=Erreur%20de%20suppression%20de%20la%20demande&type=danger");
                exit();
            }
        }
    } else {
        // Message d'erreur si la demande n'existe pas
        header("Location: ../frontend/traitement_service.php?message=Demande%20introuvable&type=danger");
        exit();
    }
} else {
    // Message d'erreur si l'ID de la demande n'est pas défini
    header("Location: ../frontend/traitement_service.php?message=ID%20de%20demande%20invalide&type=danger");
    exit(); // Terminer l'exécution après la redirection
}

?>
