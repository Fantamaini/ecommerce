<?php
if (!isset($_GET['ref'])) {
    header("Location: revente.php");
    exit();
}

$numero_commande = htmlspecialchars($_GET['ref']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merci pour votre confiance - Gamepad</title>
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
        
        .thank-you-section {
            background-color: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 600px;
            margin: 50px auto;
        }
        
        .thank-you-icon {
            width: 80px;
            height: 80px;
            background-color: #00b894;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin: 0 auto 20px;
        }
        
        .order-number {
            background-color: #f8f9fa;
            padding: 10px 15px;
            border-radius: 50px;
            display: inline-block;
            font-weight: bold;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="thank-you-section">
            <div class="thank-you-icon">
                <i class="bi bi-check2-circle"></i>
            </div>
            <h2 class="mb-3">Merci pour votre confiance !</h2>
            <p class="lead">Votre demande de revente a bien été enregistrée.</p>
            
            <div class="order-number">
                <i class="bi bi-receipt me-2"></i> N° de commande : <?= $numero_commande ?>
            </div>
            
            <p>Nous avons envoyé un email récapitulatif avec toutes les instructions pour finaliser votre revente.</p>
            
            <div class="mt-4">
                <a href="index.php" class="btn btn-primary">
                    <i class="bi bi-house-door me-2"></i> Retour à l'accueil
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>