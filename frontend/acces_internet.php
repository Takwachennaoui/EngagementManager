<?php
// Vérification du message dans l'URL
$message = isset($_GET['message']) ? urldecode($_GET['message']) : '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demande d'Accès à Internet</title>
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
            color: #00466d; /* Couleur bleue, en harmonie avec le header */
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5); /* Ombre légère pour améliorer la lisibilité */
        }

        .btn-primary {
            background-color: #00466d; /* Couleur de fond bleue */
            border-color: #00374d;
            color: white;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: #00374d; /* Couleur plus foncée au survol */
            border-color: #002b3d;
            color: #ffffff;
        }
        /* Pour les alertes */
        .alert {
    background-color: #d4edda; /* Couleur de fond vert clair */
    border-color: #c3e6cb; /* Bordure vert clair */
    color: #155724; /* Texte en vert foncé */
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

    </style>
</head>
<body>

<header>
    <h1>Demande d'Accès à Internet</h1>
    <a href="/GESTION_ENGAGEMENT/indexDM.php" class="btn btn-danger" style="position: absolute; top: 10px; right: 10px;">Accueil</a>

</header>

<main>
    <div class="form-container">
        <?php if ($message): ?>
            <div class="alert alert-success text-center">
                <p><?php echo $message; ?></p>
            </div>
        <?php endif; ?>

        <h2 id="form-title" class="text-center">Formulaire de Demande d'Accès à Internet</h2>
        <form action="../backend/submit_acces_internet.php" method="POST">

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
                <label for="date_demande" class="form-label"><strong>Date de la demande :</strong></label>
                <input type="date" id="date_demande" name="date_demande" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="applications_systemes" class="form-label"><strong>Applications et systèmes à utiliser :</strong></label>
                <textarea id="applications_systemes" name="applications_systemes" class="form-control" rows="4" required></textarea>
            </div>

            <p><strong>Conditions :</strong></p>
            <ul>
                <li>L'accès à Internet est réservé exclusivement à des fins professionnelles et doit être en lien direct avec les fonctions et responsabilités du demandeur. Le mot de passe attribué est strictement personnel et ne doit en aucun cas être partagé avec des tiers.</li>
                <li>Il est formellement interdit de télécharger des logiciels, programmes ou fichiers non professionnels.</li>
            </ul>
            <p>Je déclare avoir pris connaissance que tout abus lors de mes accès à Internet entraînerait la suspension immédiate et automatique de ma connexion.</p>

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
