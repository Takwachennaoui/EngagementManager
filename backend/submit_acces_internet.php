<?php
// Inclure le fichier de connexion
require_once 'connexion.php';

// Vérification de la méthode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérifier si toutes les variables POST sont définies
    if (isset($_POST['nom_prenom'], $_POST['service'], $_POST['date_demande'], $_POST['applications_systemes'])) {
        // Debugging: Afficher les valeurs envoyées pour chaque champ
        var_dump($_POST); // Affiche toutes les données envoyées via POST

        // Échapper les valeurs pour éviter les injections SQL
        $nom_prenom = $conn->real_escape_string($_POST['nom_prenom']);
        $service = $conn->real_escape_string($_POST['service']);
        $date_demande = $conn->real_escape_string($_POST['date_demande']);
        $applications_systemes = $conn->real_escape_string($_POST['applications_systemes']);

        // Insérer les données dans la table demandes
        $sql = "INSERT INTO demandes (nom_prenom, service, date, applications, type_demande, statut) 
                VALUES ('$nom_prenom', '$service', '$date_demande', '$applications_systemes', 'Accès à Internet', 'en attente chef')";

        if ($conn->query($sql) === TRUE) {
            // Message de confirmation à afficher après soumission
            $message = "Votre demande a été soumise avec succès. Elle est en attente de validation par votre supérieur hiérarchique. Vous recevrez une notification une fois la décision prise. Merci pour votre patience.";

            // Rediriger l'utilisateur avec le message
            header("Location: ../frontend/acces_internet.php?message=" . urlencode($message));
            exit();
        } else {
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
