<?php
// Inclure le fichier de connexion
require_once '../backend/connexion.php';

// Vérification de la méthode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérifier si toutes les variables POST sont définies
    if (isset($_POST['filiale'], $_POST['service'], $_POST['nom_prenom'], $_POST['date'], $_POST['periode'], $_POST['type_demande'], $_POST['applications'])) {
        // Échapper les valeurs pour éviter les injections SQL
        $filiale = $conn->real_escape_string($_POST['filiale']);
        $service = $conn->real_escape_string($_POST['service']);
        $nom_prenom = $conn->real_escape_string($_POST['nom_prenom']);
        $date = $conn->real_escape_string($_POST['date']);
        $periode = $conn->real_escape_string($_POST['periode']);
        $type_demande = $conn->real_escape_string($_POST['type_demande']);
        $applications = $conn->real_escape_string($_POST['applications']);

        // Récupérer la date de fin si elle est définie
        $date_fin = isset($_POST['date_fin']) ? $conn->real_escape_string($_POST['date_fin']) : null;

        // Insertion dans la base de données
        $sql = "INSERT INTO demandes (filiale, date, nom_prenom, service, periode, date_fin, type_demande, applications, statut) 
                VALUES ('$filiale', '$date', '$nom_prenom', '$service', '$periode', '$date_fin', '$type_demande', '$applications', 'en attente chef')";

        if ($conn->query($sql) === TRUE) {
            // Message de confirmation à afficher après soumission
            $message = "Votre demande a été soumise avec succès. Elle est en attente de validation par votre supérieur hiérarchique. Vous recevrez une notification une fois la décision prise. Merci pour votre patience.";

            // Rediriger l'utilisateur avec le message
            header("Location: acces_distance.php?message=" . urlencode($message));
            exit();
        } else {
            // Afficher une erreur si l'insertion échoue
            echo "Erreur : " . $conn->error;
        }
    } else {
        // Si une variable est manquante
        echo "Champs manquants dans le formulaire : ";
        var_dump($_POST); // Afficher ce qui a été envoyé
    }
} else {
    echo "Méthode non autorisée.";
}
?>
