<?php
include '../backend/connexion.php'; // Assure-toi que ce chemin est correct

// Requête SQL pour récupérer les demandes traitées par le service informatique
$sql = "SELECT * FROM demandes WHERE statut = 'traitée'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demandes Traitée - Service Informatique</title>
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
    <h1 id="form-title" class="text-center">Demandes Traitée</h1>

    <?php if ($result && $result->num_rows > 0): ?>
        <table class="table table-bordered table-striped mt-4">
            <thead class="table-primary">
                <tr>
                    <th>ID Demande</th>
                    <th>Type de Demande</th>
                    <th>Demandeur</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id_demande']); ?></td>
                        <td><?php echo htmlspecialchars($row['type_demande']); ?></td>
                        <td><?php echo htmlspecialchars($row['nom_prenom']); ?></td>
                        <td><?php echo htmlspecialchars($row['statut'] ?? 'Non défini'); ?></td>
                        <td>
                            <a href="details_demande.php?id_demande=<?php echo htmlspecialchars($row['id_demande']); ?>" class="btn btn-info btn-sm">Voir Détails</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Aucune demande traitée.</p>
    <?php endif; ?>
</div>
<!-- Pied de page -->
<footer>
    <p>&copy; 2025 - Plateforme de Gestion des Engagements | Tous droits réservés</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
