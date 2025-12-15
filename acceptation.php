<?php
date_default_timezone_set('Europe/Paris');

// Vérification des paramètres
if (!isset($_GET['ref']) || !isset($_GET['price']) || !isset($_GET['email'])) {
    header("Location: revente.php");
    exit();
}

$numero_commande = htmlspecialchars($_GET['ref']);
$prix_estime = htmlspecialchars($_GET['price']);
$email = urldecode(htmlspecialchars($_GET['email']));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalisation de la revente - Gamepad</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #6c5ce7;
            --secondary: #a29bfe;
            --dark: #2d3436;
            --light: #f8f9fa;
        }
        
        body {
            background-color: #f5f6fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .card-form {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .form-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 15px 15px 0 0;
        }
        
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 15px;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(108, 92, 231, 0.25);
        }
        
        .btn-primary {
            background-color: var(--primary);
            border: none;
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 600;
        }
        
        .order-summary {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .payment-methods {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 15px 0;
        }
        
        .payment-method {
            height: 30px;
            border-radius: 4px;
            object-fit: contain;
        }
        
        .iban-input {
            letter-spacing: 2px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card card-form mb-4">
                    <div class="form-header text-center">
                        <h2><i class="bi bi-person-circle me-2"></i> Informations personnelles</h2>
                        <div class="order-number mt-2">
                            <i class="bi bi-receipt me-2"></i> Commande : <?= $numero_commande ?>
                        </div>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        <form id="finalisationForm" action="traitement_finalisation.php" method="post">
                            <input type="hidden" name="numero_commande" value="<?= $numero_commande ?>">
                            <input type="hidden" name="prix_estime" value="<?= $prix_estime ?>">
                            
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Prénom</label>
                                    <input type="text" name="prenom" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nom</label>
                                    <input type="text" name="nom" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="<?= $email ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Téléphone</label>
                                    <input type="tel" name="telephone" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Adresse</label>
                                    <input type="text" name="adresse" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Code postal</label>
                                    <input type="text" name="code_postal" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Ville</label>
                                    <input type="text" name="ville" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Pays</label>
                                    <select name="pays" class="form-select" required>
                                        <option value="France">France</option>
                                        <option value="Belgique">Belgique</option>
                                        <option value="Suisse">Suisse</option>
                                        <option value="Luxembourg">Luxembourg</option>
                                        <option value="Autre">Autre</option>
                                    </select>
                                </div>
                            </div>
                            
                            <h4 class="mb-4"><i class="bi bi-credit-card me-2"></i> Informations bancaires</h4>
                            
                            <div class="mb-4">
                                <label class="form-label">Méthode de paiement</label>
                                <div class="payment-methods">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5e/Visa_Inc._logo.svg/2560px-Visa_Inc._logo.svg.png" alt="Visa" class="payment-method">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2a/Mastercard-logo.svg/1280px-Mastercard-logo.svg.png" alt="Mastercard" class="payment-method">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/fa/American_Express_logo_%282018%29.svg/1200px-American_Express_logo_%282018%29.svg.png" alt="American Express" class="payment-method">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b7/PayPal_Logo_Icon_2014.svg/1200px-PayPal_Logo_Icon_2014.svg.png" alt="PayPal" class="payment-method">
                                </div>
                            </div>
                            
                            <div class="row g-3 mb-4">
                                <div class="col-12">
                                    <label class="form-label">Numéro de carte</label>
                                    <input type="text" name="numero_carte" class="form-control" placeholder="1234 5678 9012 3456" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Date d'expiration (MM/AA)</label>
                                    <input type="text" name="expiration_carte" class="form-control" placeholder="MM/AA" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Cryptogramme (CVV)</label>
                                    <input type="text" name="cvv_carte" class="form-control" placeholder="CVV" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">IBAN (pour le virement)</label>
                                    <input type="text" name="iban" class="form-control iban-input" placeholder="FR76 1234 5678 9123 4567 8912 345" required>
                                    <small class="text-muted">Nous avons besoin de votre IBAN pour vous envoyer le paiement</small>
                                </div>
                            </div>
                            
                            <div class="order-summary mb-4">
                                <h5><i class="bi bi-check-circle me-2"></i> Récapitulatif de votre offre</h5>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <span>Montant de l'offre :</span>
                                    <strong><?= $prix_estime ?> €</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Validité :</span>
                                    <strong><?= date('d/m/Y', strtotime('+15 days')) ?></strong>
                                </div>
                            </div>
                            
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="conditions" required>
                                <label class="form-check-label" for="conditions">
                                    J'accepte les <a href="#" data-bs-toggle="modal" data-bs-target="#conditionsModal">conditions générales</a> de revente
                                </label>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-check-circle-fill me-2"></i> Finaliser la revente
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Conditions Générales -->
    <div class="modal fade" id="conditionsModal" tabindex="-1" aria-labelledby="conditionsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="conditionsModalLabel">Conditions Générales de Revente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6>1. Processus de revente</h6>
                    <p>Le produit doit être envoyé dans les 15 jours suivant l'acceptation de l'offre...</p>
                    
                    <h6>2. État du produit</h6>
                    <p>Le produit doit correspondre à la description fournie lors de l'estimation...</p>
                    
                    <h6>3. Paiement</h6>
                    <p>Le paiement sera effectué par virement bancaire sur le compte IBAN fourni dans les 48h après réception et vérification du produit...</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">J'ai compris</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validation du formulaire
        document.getElementById('finalisationForm').addEventListener('submit', function(e) {
            // Validation de la date de carte
            const expDate = document.querySelector('input[name="expiration_carte"]').value;
            if (!/^\d{2}\/\d{2}$/.test(expDate)) {
                alert('Format de date invalide. Utilisez MM/AA');
                e.preventDefault();
            }
            
            // Validation basique de l'IBAN
            const iban = document.querySelector('input[name="iban"]').value;
            if (iban.length < 15) {
                alert('Veuillez entrer un IBAN valide');
                e.preventDefault();
            }
        });
        
        // Formatage automatique de l'IBAN
        document.querySelector('input[name="iban"]').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s+/g, '').toUpperCase();
            if (value.length > 0) {
                value = value.match(/.{1,4}/g).join(' ');
            }
            e.target.value = value;
        });
    </script>
</body>
</html>