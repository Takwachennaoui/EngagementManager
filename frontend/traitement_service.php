<?php
// Inclure la connexion à la base de données
include '../backend/connexion.php'; // Assurez-vous que le chemin est correct

// Sélectionner les demandes dont le statut est 'en attente SI' ou 'validée par DG'
$sql = "SELECT id_demande, nom_prenom, type_demande, details, date_validation_dg 
        FROM demandes 
        WHERE statut = 'en attente SI' OR statut = 'validée par DG'";

$result = $conn->query($sql);

// Vérifier s'il y a des résultats
$demandes = $result && $result->num_rows > 0 ? $result->fetch_all(MYSQLI_ASSOC) : [];

// Vérifier s'il y a un message dans l'URL
$message = $_GET['message'] ?? '';
$type = $_GET['type'] ?? '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traitement des Demandes - Service Informatique</title>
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
        <h1 id="form-title" class="text-center">Service Informatique</h1>

        <!-- Afficher les messages -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo htmlspecialchars($type); ?> alert-dismissible fade show mt-3" role="alert">
                <?php echo htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Table des demandes -->
        <table class="table table-bordered table-striped mt-4">
        <thead class="table-primary">
    <tr>
        <th>ID Demande</th>
        <th>Nom et Prénom</th>
        <th>Type de Demande</th>
        <th>Date de Validation DG</th>
        <th>Actions</th>
    </tr>
</thead>
<tbody>
    <?php if (!empty($demandes)): ?>
        <?php foreach ($demandes as $demande): ?>
            <tr>
                <td><?php echo htmlspecialchars($demande['id_demande'] ?? ''); ?></td>
                <td><?php echo htmlspecialchars($demande['nom_prenom'] ?? 'Non renseigné'); ?></td>
                <td><?php echo htmlspecialchars($demande['type_demande'] ?? 'Non spécifié'); ?></td>
                <td><?php echo htmlspecialchars($demande['date_validation_dg'] ?? 'Non validée'); ?></td>
                <td>
                <a href="details_demande.php?id_demande=<?php echo htmlspecialchars($demande['id_demande']); ?>" class="btn btn-info btn-sm">Voir Détails</a>
        <form action="../backend/traiter_service.php" method="POST" class="d-inline">
            <input type="hidden" name="id_demande" value="<?php echo htmlspecialchars($demande['id_demande']); ?>">
            <button type="submit" class="btn btn-success btn-sm">Traiter</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="5" class="text-center">Aucune demande en attente de traitement.</td>
        </tr>
    <?php endif; ?>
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