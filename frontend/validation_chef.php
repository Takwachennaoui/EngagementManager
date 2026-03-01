<?php
include '../backend/connexion.php'; // Connexion à la base de données

// Récupération des demandes en attente de validation par le chef
$sql = "SELECT 
            id_demande, 
            COALESCE(filiale, 'Non spécifiée') AS filiale, 
            COALESCE(nom_prenom, 'Non spécifié') AS nom_prenom, 
            COALESCE(service, 'Non spécifié') AS service, 
            COALESCE(type_demande, 'Non spécifié') AS type_demande, 
            date_creation 
        FROM demandes 
        WHERE statut = 'en attente chef'";
$result = $conn->query($sql);

// Gestion des messages passés dans l'URL
$message = isset($_GET['message']) ? $_GET['message'] : '';
$type = isset($_GET['type']) ? $_GET['type'] : '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validation Chef</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        margin: 0;
        padding: 0;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }
    
    .container {
        flex: 1;
        margin-top: 30px;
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
        position: sticky;
        bottom: 0;
        width: 100%;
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

    #form-title {
        color: #00466d;
        text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);
    }

    .alert {
        margin-top: 10px;
    }

    .table {
        margin-top: 20px;
        width: 100%;
        border-collapse: collapse;
    }

    .table th, .table td {
        padding: 10px;
        text-align: center;
    }

    .table th {
        background-color: #333;
        color: white;
    }

    .table td {
        background-color: #fff;
        border: 1px solid #ddd;
    }

    .table-striped tbody tr:nth-child(odd) {
        background-color: #f2f2f2;
    }

    .btn-close {
        background-color: transparent;
    }
</style>
</head>
<body>
<a href="/GESTION_ENGAGEMENT/indexDM.php" class="btn btn-danger" style="position: absolute; top: 10px; right: 10px;">Accueil</a>

    <div class="container mt-4">
        <h1 id="form-title" class="text-center">Chef Hiérarchique</h1>

        <!-- Affichage des messages d'alerte -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo htmlspecialchars($type ?? 'info'); ?> alert-dismissible fade show mt-3" role="alert">
                <?php echo htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Tableau des demandes -->
        <table class="table table-bordered table-striped mt-4">
            <thead class="table-dark">
                <tr>
                    <th>ID Demande</th>
                    <th>Nom et Prénom</th>
                    <th>Service</th>
                    <th>Date de Création</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
            <td><?php echo htmlspecialchars($row['id_demande'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($row['nom_prenom'] ?? 'Non spécifié'); ?></td>
            <td><?php echo htmlspecialchars($row['service'] ?? 'Non spécifié'); ?></td>
            <td><?php echo htmlspecialchars($row['date_creation'] ?? ''); ?></td>
            <td>

            <!-- Lien vers le formulaire du demandeur -->
            <a href="details_demande.php?id_demande=<?php echo htmlspecialchars($row['id_demande']); ?>" class="btn btn-info btn-sm">Voir Détails</a>

                            <!-- Actions de validation -->
                <form action="../backend/traiter_chef.php" method="POST" class="d-inline">
                    <input type="hidden" name="id_demande" value="<?php echo htmlspecialchars($row['id_demande']); ?>">
                    <button type="submit" name="action" value="valider" class="btn btn-success btn-sm">Valider</button>
                    <button type="submit" name="action" value="refuser" class="btn btn-danger btn-sm">Refuser</button>
                </form>
                
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<!-- Pied de page -->
<footer>
    <p>&copy; 2025 - Plateforme de Gestion des Engagements | Tous droits réservés</p>
</footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
