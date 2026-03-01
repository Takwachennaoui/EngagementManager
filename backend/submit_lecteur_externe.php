<?php
include 'connexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Vérifie si la clé 'type_lecteur' existe dans le formulaire
    if (isset($_POST['type_lecteur'])) {
        $nom_prenom = $_POST['nom_prenom'];
        $service = $_POST['service'];
        $demande = $_POST['demande'];
        $type_lecteur = $_POST['type_lecteur']; // S'assure que le champ est bien soumis
        $engagement = $_POST['engagement'];

        // Vérifie que la colonne 'extra_info' existe dans la base de données
        $sql = "INSERT INTO demandes (type_demande, nom_prenom, service, details)
                VALUES ('Lecteur externe', ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $nom_prenom, $service, $demande);

        if ($stmt->execute()) {
            // Affichage du message de validation
            $message = "Votre demande a été soumise avec succès. Elle est en attente de validation par votre supérieur hiérarchique. Vous recevrez une notification une fois la décision prise. Merci pour votre patience.";
            $stmt->close();
        } else {
            // En cas d'erreur, afficher un message d'erreur
            $message = "Erreur : " . $stmt->error;
        }

        $conn->close();
    } else {
        $message = "Erreur : le champ 'type_lecteur' est manquant.";
    }
} else {
    // Si le formulaire n'est pas soumis en POST, ne rien faire
    $message = "Erreur : Formulaire non soumis.";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engagement pour déverrouillage d'un lecteur externe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
    color: #333;
    margin: 0;
    padding: 0;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    background-image: url('imagee.jpg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    background-color: rgba(0, 0, 0, 0.5); /* Améliore la lisibilité */
        }

        header {
            background-color: rgba(0, 70, 109, 0.8);
            color: white;
            padding: 10px 0;
            text-align: center;
            border-bottom: 3px solid #00466d;
            position: relative;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        header h1 {
            font-size: 2.8rem;
            font-weight: 700;
            margin-top: 0;
        }

        header .logo {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            height: 130px;
            width: auto;
        }

        .form-container {
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
            padding: 30px;
            max-width: 800px;
            margin: 30px auto;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        footer {
            background-color: #343a40;
            color: white;
            padding: 10px 0;
            text-align: center;
            font-size: 0.9rem;
        }

        footer a {
            color: rgb(159, 177, 194);
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
            color: #007bff;
        }
        /* Pour les alertes */
.alert {
    background-color: #f8d7da;
    border-color: #f5c6cb;
    color: #721c24;
    border-radius: 5px;
    padding: 15px;
    font-size: 1rem;
}

/* Pour les boutons */
button[type="submit"] {
    transition: background-color 0.3s ease;
}

button[type="submit"]:hover {
    background-color: #0056b3;
}
#form-title {
            color: #00466d; /* Couleur bleue, en harmonie avec le header */
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5); /* Ombre légère pour améliorer la lisibilité */
        }

    </style>
</head>
<body>

<header>
    <h1>Engagement pour lecteur externe</h1>
</header>

<main>
    <div class="form-container">
        <?php if (isset($message)): ?>
            <div class="message">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        <h2 id="form-title" class="text-center">Demande d'Engagement pour Lecteur Externe</h2>
        <form action="../backend/submit_lecteur_externe.php" method="POST">

        <div class="mb-3">
            <label for="filiale" class="form-label"><strong>Filiale :</strong></label>
            <input type="text" id="filiale" name="filiale" class="form-control" placeholder="Exemple : Filiale Tunis" required>
        </div>

        <div class="mb-3">
            <label for="service" class="form-label"><strong>Service :</strong></label>
            <input type="text" id="service" name="service" class="form-control" placeholder="Service IT, RH, etc." required>
        </div>

        <div class="mb-3">
            <label for="nom_prenom" class="form-label"><strong>Nom et Prénom :</strong></label>
            <input type="text" id="nom_prenom" name="nom_prenom" class="form-control" placeholder="Votre nom complet" required>
        </div>

        <div class="mb-3">
            <label for="date_engagement" class="form-label"><strong>Date de la demande :</strong></label>
            <input type="date" id="date_engagement" name="date_engagement" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label"><strong>Type de demande :</strong></label><br>
            <input type="radio" id="nouvelle" name="demande" value="nouvelle" required>
            <label for="nouvelle">Nouvelle</label>
            <input type="radio" id="renouvellement" name="demande" value="renouvellement" required>
            <label for="renouvellement">Renouvellement</label>
        </div>

        <div class="mb-3">
            <label for="roleSelection" class="form-label"><strong>Type:</strong></label>
            <select id="roleSelection" class="form-select" name="type_lecteur">
                <option value="">Sélectionnez type ...</option>
                <option value="flash_disque">Flash disque</option>
                <option value="cd_dvd">Lecteur CD/DVD</option>
                <option value="graveur_cd_dvd">Graveur CD/DVD</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="engagement" class="form-label"><strong>Applications et systèmes à utiliser:</strong></label>
            <textarea id="engagement" name="engagement" class="form-control" rows="4" placeholder="Liste des applications et systèmes nécessaires"></textarea>
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-primary">Soumettre</button>
        </div>
        </form>
    </div>
</main>

<footer>
    <p>&copy; 2025 Gestion des Engagements. Tous droits réservés.</p>
</footer>

</body>
</html>
