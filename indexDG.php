<?php
session_start();
include 'backend/connexion.php';

if (!isset($_SESSION['matricule'])) {
    header("Location: login.php");
    exit();
}

// Gestion de la déconnexion
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}


$matricule = $_SESSION['matricule'];
$role = $_SESSION['role']; // Récupérer le rôle depuis la session

// Requête SQL pour récupérer les informations spécifiques de l'employé
$query = "SELECT nom, prenom, role FROM utilisateurs WHERE matricule = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $matricule);
$stmt->execute();
$result = $stmt->get_result();
$employe = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plateforme de Gestion des Engagements</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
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
    padding: 15px 0; /* Légèrement augmenter le padding */
    text-align: center;
    border-bottom: 3px solid #00466d;
    position: relative;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
}

header h1 {
    font-size: 3rem; /* Taille de police légèrement plus grande */
    font-weight: 700;
    margin: 8px 0; /* Marges ajustées */
}

header p {
    font-size: 1rem; /* Taille de police légèrement augmentée */
    font-weight: 400;
    margin: 8px 0; /* Marges ajustées */
}

header select {
    max-width: 350px; /* Légèrement élargi */
    margin-top: 15px;
    font-size: 1rem; /* Taille de police un peu plus grande */
    padding: 8px; /* Légèrement augmenter le padding */
    border-radius: 6px;
    border: 1px solid #ddd;
    background-color: #fff;
    color: #333;
}

header .logo {
    position: absolute;
    left: 20px;
    top: 50%;
    transform: translateY(-50%);
    height: 120px; /* Taille légèrement augmentée */
    width: auto;
}


        main {
            flex: 1;
            padding: 40px 20px;
            background-color: rgba(255, 255, 255, 0.9);
        }

        .card {
            border: none;
            border-radius: 5.5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            background-color: rgba(255, 255, 255, 0.6);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
        }

        .card-text {
            font-size: 1.1rem;
            color: #555;
        }

        .card-body {
            padding: 10px;
            text-align: center;
        }

        footer {
            background-color: #343a40;
            color: white;
            padding: 5px 0;
            text-align: center;
            font-size: 0.9rem;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 35px;
        }

        footer a {
            color: rgb(159, 177, 194);
            text-decoration: none;
            font-weight: 20;
        }

        footer a:hover {
            text-decoration: underline;
            color: #007bff;
        }

        .message {
            background-color: #f1f3f5;
            padding: 20px;
            border-radius: 8px;
            margin-top: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }       

        .fade-in {
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
            }
            100% {
                opacity: 1;
            }
        }
    </style>
    
</head>
<body>

<?php
// Afficher le contenu selon le rôle
function getContentByRole($role) {
    if ($role === 'demandeur') {
        return '<div>Contenu pour le demandeur</div>';
    } elseif ($role === 'serviceInfo') {
        return '<div>Contenu pour le service informatique</div>';
    }
    return '<div>Page non trouvée</div>';
}
?>
<?php
function getOptionsByRole($role) {
    $options = ['demandeur']; // "demandeur" est toujours affiché

    // Ajouter les options en fonction du rôle
    switch ($role) {
        case 'chef':
            $options[] = 'chef hiérarchique';
            break;
        case 'dg':
            $options[] = 'chef hiérarchique';
            $options[] = 'direction générale';
            break;
        case 'serviceInfo':
            $options[] = 'service informatique';
            break;
    }

    return $options;
}
?>

<!-- En-tête -->



<header> <!-- Logo -->
    <img src="poulina.png" alt="Logo" class="logo">
 <div class="container">
        <h1>Plateforme de Gestion des Engagements</h1>
        <p>Optimisez vos processus et simplifiez la gestion des engagements</p>
    </div>
     <!-- Afficher le nom de l'utilisateur -->
     <div class="container">
        <p>Bonjour, <?php echo $employe['prenom'] . ' ' . $employe['nom']; ?> !</p>
    </div>

    <!-- Champ de sélection déplacé à droite -->
    <div class="container d-flex">
        <select id="roleSelection" class="form-select ms-auto" onchange="updateContent()">
            <option value="demandeur" selected>Demandeur</option>
            <option value="chef">Chef Hiérarchique</option>
            <option value="dg">Direction Générale</option>
        </select>
    </div>
    <!-- Logo à gauche -->
    <img src="poulina.png" alt="Logo" class="logo"> <!-- Remplace 'logoo.png' par ton image -->
</header>

<!-- Contenu principal -->
<main class="container fade-in">
    <!-- Contenu dynamique -->
    <div id="dynamicContent" class="text-center">
        <!-- Contenu initial pour le demandeur -->
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                updateContent(); // Afficher directement le contenu pour le demandeur
            });
        </script>
    </div>

     <!-- Lien de déconnexion -->
     <a href="login.php?logout=true" class="btn btn-danger" style="position: absolute; top: 10px; right: 10px;">Déconnexion</a>
</header>
</main>

<!-- Pied de page -->
<footer>
    <p>&copy; 2025 - Plateforme de Gestion des Engagements | Tous droits réservés</p>
</footer>

<!-- Script pour gestion dynamique -->
<script>
function updateContent() {
    const role = document.getElementById("roleSelection").value;
    const dynamicContent = document.getElementById("dynamicContent");

    let content = "";

    if (role === "demandeur") {
        content = `
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <div class="col">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Accès à Distance</h5>
                            <p class="card-text">Demandez un accès à distance en quelques étapes simples.</p>
                            <a href="frontend/acces_distance.php" class="btn btn-outline-primary">Faire une demande</a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Engagement Internet</h5>
                            <p class="card-text">Souscrivez à nos services Internet adaptés à vos besoins.</p>
                            <a href="frontend/acces_internet.php" class="btn btn-outline-primary">Faire une demande</a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Clé 4G</h5>
                            <p class="card-text">Demandez une clé 4G pour améliorer votre connectivité.</p>
                            <a href="frontend/cle_4g.php" class="btn btn-outline-primary">Faire une demande</a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Lecteur Externe</h5>
                            <p class="card-text">Faites une demande pour obtenir un lecteur externe.</p>
                            <a href="frontend/lecteur_externe.php" class="btn btn-outline-primary">Faire une demande</a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Partage de Ressources</h5>
                            <p class="card-text">Demandez un accès pour partager vos ressources.</p>
                            <a href="frontend/partage.php" class="btn btn-outline-primary">Faire une demande</a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Power BI</h5>
                            <p class="card-text">Accédez aux outils de visualisation de données Power BI.</p>
                            <a href="frontend/power_bi.php" class="btn btn-outline-primary">Faire une demande</a>
                        </div>
                    </div>
                </div>
            </div>`;
    } else if (role === "chef") {
        content = `
            <div class="message">
                <h2 class="fw-bold">Validation des Demandes</h2>
                <p class="text-muted">Accédez à la liste des demandes en attente pour les valider ou les refuser.</p>
                <a href="frontend/validation_chef.php" class="btn btn-primary">Valider les demandes</a>
            </div>`;
    } else if (role === "dg") {
        content = `
            <div class="message">
                <h2 class="fw-bold">Validation des Demandes</h2>
                <p class="text-muted">Accédez aux demandes validées par le Chef et en attente de validation par la Direction Générale.</p>
                <a href="frontend/validation_dg.php" class="btn btn-primary">Valider les demandes</a>
            </div>`;
    } else if (role === "serviceInfo") {
        content = `
            <div class="message">
                <h2 class="fw-bold">Gestion du Service Informatique</h2>
                <p class="text-muted">Accédez aux demandes pour gérer les aspects techniques du service.</p>
                <a href="frontend/traitement_service.php" class="btn btn-primary">Gérer les demandes</a>
                <br><br>
                <h2 class="fw-bold">Demandes Traitée</h2>
                <p class="text-muted">Accédez à la liste des demandes traitées par le service informatique.</p>
                <a href="frontend/traitement_demande.php" class="btn btn-primary">Voir les demandes traitées</a>
            </div>`;
    }

    dynamicContent.innerHTML = content;
}
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
