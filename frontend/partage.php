<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaires de Demande</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>

button[type="submit"] {
    background-color: #00466d; /* Couleur de base */
    color: white; /* Couleur du texte */
    border: none; /* Supprime les bordures */
    padding: 10px 20px; /* Espacement interne */
    font-weight: 500; /* Épaisseur du texte */
    border-radius: 5px; /* Coins arrondis */
    transition: background-color 0.3s ease; /* Animation fluide */
}

button[type="submit"]:hover {
    background-color: #0056b3; /* Couleur au survol */
    cursor: pointer; /* Curseur pointeur */
}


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
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            padding: 30px;
            max-width: 800px;
            margin: 30px auto;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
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
#form-title {
            color: #00466d; /* Couleur bleue, en harmonie avec le header */
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5); /* Ombre légère pour améliorer la lisibilité */
        }

    </style>
</head>
<body>  
      <header>
        <h1>Formulaires de Demande d’un Partage Réseau</h1>
        <a href="/GESTION_ENGAGEMENT/indexDM.php" class="btn btn-danger" style="position: absolute; top: 10px; right: 10px;">Accueil</a>

    </header>

    <main>
        <?php
        // Récupérer le message de l'URL
        if (isset($_GET['message'])) {
            $message = htmlspecialchars($_GET['message']);
            echo "<div class='alert alert-info'>$message</div>";
        }
        ?>

        <div class="form-container">
        <h2 id="form-title" class="text-center">Fiche de Demande d’un Partage Réseau</h2>

            <form action="../backend/submit_partage.php" method="POST">
                <div class="form-group">
                    <label for="filiale" class="form-label">Filiale :</label>
                    <input type="text" id="filiale" name="filiale" class="form-control" placeholder="Exemple : Filiale Tunis" required>
                </div>
                <div class="form-group">
                    <label for="nom_prenom" class="form-label">Nom et Prénom :</label>
                    <input type="text" id="nom_prenom" name="nom_prenom" class="form-control" placeholder="Votre nom complet" required>
                </div>
                <div class="form-group">
                    <label for="date" class="form-label">Date de la demande :</label>
                    <input type="date" id="date" name="date" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="service" class="form-label">Service :</label>
                    <input type="text" id="service" name="service" class="form-control" placeholder="Service IT, RH, etc." required>
                </div>
                <div class="form-group">
                    <label for="nom_poste" class="form-label">Nom du Poste à Partager :</label>
                    <input type="text" id="nom_poste" name="nom_poste" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="dossier" class="form-label">Dossier :</label>
                    <textarea id="dossier" name="dossier" class="form-control" required></textarea>
                </div>
                <div class="form-group">
                    <label for="utilisateurs" class="form-label">Utilisateurs de Partage :</label>
                    <textarea id="utilisateurs" name="utilisateurs" class="form-control"></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Droit d’Accès :</label>
                    <div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" id="lecture_seule" name="droit_acces" value="lecture_seule" required>
                            <label class="form-check-label" for="lecture_seule">Lecture seule</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" id="ecriture_seule" name="droit_acces" value="ecriture_seule" required>
                            <label class="form-check-label" for="ecriture_seule">Écriture seule</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" id="lecture_ecriture" name="droit_acces" value="lecture_ecriture" required>
                            <label class="form-check-label" for="lecture_ecriture">Lecture et écriture</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" id="controle_total" name="droit_acces" value="controle_total" required>
                            <label class="form-check-label" for="controle_total">Contrôle Total</label>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="applications" class="form-label">Applications et systèmes à utiliser :</label>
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