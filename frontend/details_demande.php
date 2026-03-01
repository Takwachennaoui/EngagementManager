<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la Demande</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f3f6fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
        }

        .card-container {
            background: #ffffff;
            padding: 20px;
            border-radius: 12px;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            text-align: center;
            margin-bottom: 15px;
        }

        .card-title {
            font-size: 1.8rem;
            font-weight: 600;
            color: #00466d;
        }

        .card-content {
            background: #f8f9fc;
            padding: 15px;
            border-radius: 8px;
        }

        .info-item {
            margin-bottom: 10px;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 8px;
        }

        .info-label {
            font-weight: bold;
            font-size: 0.9rem;
            color: #00466d;
        }

        .info-value {
            font-size: 0.95rem;
            color: #333;
            white-space: pre-wrap;
        }

        .btn-secondary {
            display: block;
            margin: 15px auto 0;
            padding: 8px 16px;
            background-color: #00466d;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 6px;
            font-size: 0.9rem;
            width: 150px;
            text-transform: uppercase;
        }

        .btn-secondary:hover {
            background-color: #006494;
        }
    </style>
</head>
<body>
    <div class="card-container">
        <div class="card-header">
            <h1 class="card-title">Détails de la Demande</h1>
        </div>
        <div class="card-content">
            <?php
            include '../backend/connexion.php';
            error_reporting(E_ALL);
            ini_set('display_errors', 1);

            $id_demande = $_GET['id_demande'] ?? null;

            if ($id_demande) {
                $sql = "SELECT * FROM demandes WHERE id_demande = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('i', $id_demande);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $demande = $result->fetch_assoc();

                    $details = [
                        'Type de Demande' => $demande['type_demande'] ?? 'Non précisé',
                        'Filiale' => $demande['filiale'] ?? 'PGH',
                        'Service' => $demande['service'] ?? 'Non précisé',
                        'Nom et Prénom' => $demande['nom_prenom'] ?? 'Non précisé',
                        'Applications' => $demande['applications'] ?? 'Non précisé',
                        // Vérification de la description et des dates
                        'Description' => (!empty($demande['description']) ? $demande['description'] : 'à partir de l acceptation de la demande')
                                         . (!empty($demande['date_debut']) ? "\nPériode : à partir de l'acceptation de la demande" : '')
                                         . (!empty($demande['date_fin']) ? " jusqu'au " . $demande['date_fin'] : ''),
                        'Statut' => $demande['statut'] ?? 'Non précisé'
                    ];
                    
                    
                    
                    
                    
                    

                    foreach ($details as $label => $value) {
                        echo '<div class="info-item">';
                        echo '<div class="info-label">' . htmlspecialchars($label) . '</div>';
                        echo '<div class="info-value">' . nl2br(htmlspecialchars($value)) . '</div>';
                        echo '</div>';
                    }

                } else {
                    echo "<p>Aucune demande trouvée.</p>";
                }
            } else {
                echo "<p>ID de demande manquant.</p>";
            }
            ?>
        </div>
        <a href="validation_chef.php" class="btn-secondary">Retour à la liste</a>
    </div>
</body>
</html>
