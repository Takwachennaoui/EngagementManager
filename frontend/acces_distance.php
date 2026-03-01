<?php 
$message = ""; // Initialisation de la variable $message

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include '../backend/connexion.php';

    // Récupération des données du formulaire
    $filiale = $_POST['filiale'];
    $date = $_POST['date'];
    $nom_prenom = $_POST['nom_prenom'];
    $service = $_POST['service'];
    $periode = $_POST['periode'];
    $date_fin = $_POST['date_fin'] ?? null; // Récupération de la date de fin si disponible
    $type_demande = $_POST['type_demande'];
    $applications = $_POST['applications'];

    // Insertion dans la base de données
    $sql = "INSERT INTO demandes (filiale, date, nom_prenom, service, periode, date_fin,type_demande, applications, statut) 
    VALUES ('$filiale', '$date', '$nom_prenom', '$service', '$periode', '$date_fin', '$type_demande', '$applications', 'en attente chef')";

    if ($conn->query($sql)) {
        $message = "Votre demande a été soumise avec succès. Elle est en attente de validation par votre supérieur hiérarchique. Vous recevrez une notification une fois la décision prise. Merci pour votre patience.";
    } else {
        $message = "Une erreur s'est produite lors de l'envoi de votre demande. Veuillez réessayer.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demande d'Accès à Distance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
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

        #form-title {
            color: #00466d;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);
        }

        .btn-primary {
            background-color: #00466d;
            border-color: #00374d;
            color: white;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: #00374d;
            border-color: #002b3d;
            color: #ffffff;
        }
        
        .alert {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
            border-radius: 5px;
            padding: 15px;
            font-size: 1rem;
        }

        button[type="submit"] {
            transition: background-color 0.3s ease;
        }

        button[type="submit"]:hover {
            background-color: #0056b3;
        }

        .hidden {
            display: none;
        }

    </style>
    <script>
        function toggleDateField() {
            const periodeTemporaire = document.getElementById('temporaire');
            const dateFinField = document.getElementById('date-fin-group');
            dateFinField.style.display = periodeTemporaire.checked ? 'block' : 'none';
        }
    </script>
</head>
<body>
 <!-- Vérifier si un message est passé via l'URL -->
 <?php
    if (isset($_GET['message'])) {
        // Afficher le message de confirmation
        echo '<div class="alert alert-success text-center">' . htmlspecialchars($_GET['message']) . '</div>';
    }
    ?>

<header>
    <div class="container">
        <h1>Demande d'Accès à Distance</h1>
        <a href="/GESTION_ENGAGEMENT/indexDM.php" class="btn btn-danger" style="position: absolute; top: 10px; right: 10px;">Accueil</a>
    </div>
</header>

<main>
    <div class="form-container">
        <?php if ($message): ?>
            <div class="alert alert-success text-center">
                <p><?php echo $message; ?></p>
            </div>
        <?php endif; ?>

        <h2 id="form-title" class="text-center">Formulaire d'Accès à Distance</h2>
        <form action="" method="POST">
            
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
                <label for="date" class="form-label"><strong>Date de la demande :</strong></label>
                <input type="date" id="date" name="date" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label"><strong>Période :</strong></label>
                <div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" id="temporaire" name="periode" value="temporaire" onclick="toggleDateField()" required>
                        <label class="form-check-label" for="temporaire">Temporaire</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" id="permanent" name="periode" value="permanent" onclick="toggleDateField()" required>
                        <label class="form-check-label" for="permanent">Permanent</label>
                    </div>
                </div>
            </div>

            <div class="mb-3 hidden" id="date-fin-group" style="display: none;">
                <label for="date_fin" class="form-label"><strong>Date de fin :</strong></label>
                <input type="date" id="date_fin" name="date_fin" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label"><strong>Type d'accès :</strong></label>
                <div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" id="totale" name="type_demande" value="totale" required>
                        <label class="form-check-label" for="totale">Totale</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" id="personnalise" name="type_demande" value="personnalise" required>
                        <label class="form-check-label" for="personnalise">Personnalisé</label>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="applications" class="form-label"><strong>Applications et systèmes à utiliser :</strong></label>
                <textarea id="applications" name="applications" class="form-control" rows="4" placeholder="Liste des applications et systèmes nécessaires"></textarea>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary">Soumettre</button>
            </div>
        </form>
    </div>
</main>

<footer>
    <p>© 2025 Gestion des Engagements - Tous droits réservés</p>
</footer>

</body>
</html>