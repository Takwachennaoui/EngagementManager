<?php
session_start();
include 'backend/connexion.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $matricule = $_POST['matricule'];

    // Requête pour vérifier l'utilisateur dans la base de données
    $query = "SELECT * FROM utilisateurs WHERE matricule = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $matricule);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['matricule'] = $user['matricule'];
        $_SESSION['role'] = $user['role'];

        // Vérification des rôles et redirection
        $demandeur_service_info = ['7160582', '7094038', '8705597', '9625215', '7085540', '9622195'];
        if (in_array($user['matricule'], $demandeur_service_info)) {
            // Si l'utilisateur est à la fois un demandeur et du service informatique
            header("Location: indexSI.php");
        } elseif ($user['matricule'] === '09478032') {
            // Si c'est le chef hiérarchique
            header("Location: indexCHEF.php");
        } elseif ($user['matricule'] === '00733297') {
            // Si c'est le directeur général et chef hiérarchique
            header("Location: indexDG.php");
        } else {
            // Si c'est un demandeur classique
            header("Location: indexDM.php");
        }
        exit();
    } else {
        $error = "Matricule incorrect";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | Plateforme de Gestion</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
    body {
        font-family: 'Roboto', sans-serif;
        background-color: #f4f6f9;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .login-container {
        background-color: rgba(255, 255, 255, 0.8);
        padding: 60px;  /* Augmenter l'espace intérieur */
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 500px;  /* Augmenter la largeur maximale */
    }

    .login-container img {
        display: block;
        margin: 0 auto 20px;
        max-width: 300px; /* Taille du logo agrandie */
    }

    .login-container h1 {
        font-size: 2rem; /* Réduire la taille du titre */
        margin-bottom: 15px;
        text-align: center;
        color: #00466d;
    }

    .login-container p {
        font-size: 0.9rem; /* Réduire la taille de la phrase */
        text-align: center;
        color: #666;
        margin-bottom: 20px;
    }

    .form-control {
        margin-bottom: 20px;
        border-radius: 5px;
        border: 1px solid #ddd;
    }

    .btn-primary {
        width: 100%;
        background-color: #00466d;
        border: none;
        font-size: 1.1rem;
        font-weight: bold;
        padding: 12px;
        border-radius: 5px;
    }

    .btn-primary:hover {
        background-color: #003354;
    }

    .error {
        color: red;
        text-align: center;
        margin-top: 10px;
    }

    .footer {
        text-align: center;
        font-size: 0.9rem;
        color: #666;
        margin-top: 30px;
    }

    .footer a {
        color: #00466d;
        text-decoration: none;
    }

    .footer a:hover {
        text-decoration: underline;
    }
</style>

</head>
<body>

    <div class="login-container">
        <img src="images.png" alt="Logo de l'entreprise">
        <h1>Connexion à la Plateforme</h1>
        <p class="text-center text-muted">Connectez-vous pour accéder à votre espace.</p>
        
        <form method="post" action="login.php">
            <div class="mb-3">
                <label for="matricule" class="form-label">Matricule</label>
                <input type="text" id="matricule" name="matricule" class="form-control" placeholder="Entrez votre matricule" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Se connecter</button>
            
            <?php if ($error): ?>
                <p class="error"><?php echo $error; ?></p>
            <?php endif; ?>
        </form>
        
        <div class="footer">
            <p>&copy; 2025 Plateforme de Gestion des Engagements  <a href="terms.html">Conditions d'utilisation</a></p>
        </div>
    </div>

</body>
</html>
