<?php
date_default_timezone_set('Europe/Paris');

// Vérifier que les paramètres sont présents
if (!isset($_GET['ref']) || !isset($_GET['price']) || !isset($_GET['email'])) {
    header("Location: revente.php");
    exit();
}

$numero_commande = htmlspecialchars($_GET['ref']);
$prix_estime = htmlspecialchars($_GET['price']);
$email = htmlspecialchars($_GET['email']); // Ajout de cette ligne
$date_limite = date('d/m/Y', strtotime('+15 days')); // Validité de 15 jours
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation d'estimation - Gamepad</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #6c5ce7;
            --secondary: #a29bfe;
            --dark: #2d3436;
            --light: #f8f9fa;
            --success: #00b894;
        }
        
        body {
            background-color: #f5f6fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .confirmation-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 800px;
            margin: 2rem auto;
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .price-display {
            font-size: 3rem;
            font-weight: 700;
            color: var(--primary);
            margin: 1.5rem 0;
            text-align: center;
        }
        
        .order-number {
            background-color: rgba(255, 255, 255, 0.2);
            padding: 8px 20px;
            border-radius: 50px;
            display: inline-block;
            font-size: 0.9rem;
        }
        
        .feature-box {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border-left: 4px solid var(--primary);
        }
        
        .btn-accept {
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s;
        }
        
        .btn-accept:hover {
            background-color: #5649d1;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(108, 92, 231, 0.4);
        }
        
        .timeline {
            position: relative;
            padding-left: 30px;
            margin: 2rem 0;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 10px;
            top: 0;
            bottom: 0;
            width: 2px;
            background-color: var(--secondary);
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 1.5rem;
        }
        
        .timeline-icon {
            position: absolute;
            left: -30px;
            top: 0;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background-color: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="confirmation-card">
            <div class="card-header">
                <h2><i class="bi bi-check-circle-fill me-2"></i> Estimation confirmée</h2>
                <div class="order-number mt-3">
                    <i class="bi bi-receipt me-2"></i> Référence : <?= $numero_commande ?>
                </div>
            </div>
            
            <div class="card-body p-4 p-md-5">
                <div class="row">
                    <div class="col-md-6">
                        <div class="text-center">
                            <div class="price-display"><?= $prix_estime ?> €</div>
                            <p class="text-muted">Valable jusqu'au <?= $date_limite ?></p>
                            
                            <a href="acceptation.php?ref=<?= $numero_commande ?>&price=<?= $prix_estime ?>&email=<?= urlencode($email) ?>" class="btn btn-accept btn-lg mt-3">
                                <i class="bi bi-check-circle-fill me-2"></i> Accepter l'offre
                            </a>
                            
                            <div class="mt-4">
                                <p class="small text-muted">
                                    <i class="bi bi-info-circle me-2"></i> Vous recevrez également cette estimation par email.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="feature-box">
                            <h4><i class="bi bi-truck me-2"></i> Expédition gratuite</h4>
                            <p class="mb-0">Nous prenons en charge tous les frais d'expédition pour vos produits.</p>
                        </div>
                        
                        <div class="feature-box">
                            <h4><i class="bi bi-shield-check me-2"></i> Paiement sécurisé</h4>
                            <p class="mb-0">Votre paiement est 100% sécurisé avec notre système de protection.</p>
                        </div>
                        
                        <div class="feature-box">
                            <h4><i class="bi bi-clock-history me-2"></i> Rapidité</h4>
                            <p class="mb-0">Paiement sous 48h après réception et vérification de votre produit.</p>
                        </div>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <h4 class="mb-4"><i class="bi bi-question-circle me-2"></i> Comment ça marche ?</h4>
                
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-icon">
                            <i class="bi bi-1"></i>
                        </div>
                        <h5>Acceptez votre offre</h5>
                        <p class="text-muted">Cliquez sur "Accepter l'offre" et complétez vos informations.</p>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-icon">
                            <i class="bi bi-2"></i>
                        </div>
                        <h5>Préparez votre produit</h5>
                        <p class="text-muted">Réinitialisez votre appareil et prenez des photos sous tous les angles.</p>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-icon">
                            <i class="bi bi-3"></i>
                        </div>
                        <h5>Expédition</h5>
                        <p class="text-muted">Nous vous envoyons une étiquette prépayée pour l'envoi.</p>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-icon">
                            <i class="bi bi-4"></i>
                        </div>
                        <h5>Paiement</h5>
                        <p class="text-muted">Après vérification, nous procédons au virement sous 48h.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <a href="revente.php" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-2"></i> Retour à l'estimation
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>