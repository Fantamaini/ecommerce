<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estimation Revente - Gamepad</title>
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
        
        .gradient-bg {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        }
        
        .card-estimation {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s;
        }
        
        .card-estimation:hover {
            transform: translateY(-5px);
        }
        
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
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
            letter-spacing: 0.5px;
        }
        
        .btn-primary:hover {
            background-color: #5649d1;
        }
        
        .product-image {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        
        .product-image:hover {
            transform: scale(1.02);
        }
        
        .feature-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: rgba(108, 92, 231, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            color: var(--primary);
            font-size: 20px;
        }
        
        .step-progress {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }
        
        .step-progress::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 3px;
            background-color: #e0e0e0;
            z-index: 1;
        }
        
        .step-progress .step {
            position: relative;
            z-index: 2;
            text-align: center;
            width: 100%;
        }
        
        .step-progress .step.active .step-circle {
            background-color: var(--primary);
            color: white;
        }
        
        .step-progress .step.completed .step-circle {
            background-color: var(--success);
            color: white;
        }
        
        .step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-weight: bold;
            color: #999;
        }
        
        .step-label {
            font-size: 14px;
            color: #666;
            font-weight: 500;
        }
        
        .step.active .step-label {
            color: var(--primary);
            font-weight: 600;
        }
        
        .step.completed .step-label {
            color: var(--success);
        }
        
        .product-details {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .price-display {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
        }
        
        .condition-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-new {
            background-color: #d1fae5;
            color: #065f46;
        }
        
        .badge-good {
            background-color: #dbeafe;
            color: #1e40af;
        }
        
        .badge-acceptable {
            background-color: #fee2e2;
            color: #991b1b;
        }
        
        .details-collapse .card {
            border: none;
            border-radius: 10px;
            margin-bottom: 10px;
        }
        
        .details-collapse .card-header {
            background-color: rgba(108, 92, 231, 0.1);
            border: none;
            border-radius: 10px !important;
            padding: 15px;
            cursor: pointer;
        }
        
        .details-collapse .card-body {
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 0 0 10px 10px;
        }
        
        .payment-methods img {
            height: 30px;
            margin-right: 10px;
            opacity: 0.7;
            transition: opacity 0.3s;
        }
        
        .payment-methods img:hover {
            opacity: 1;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="text-center mb-5">
                    <h1 class="display-5 fw-bold mb-3">Estimation de revente</h1>
                    <p class="lead text-muted">Obtenez une estimation précise de vos produits gaming en quelques clics</p>
                </div>
                
                <div class="step-progress">
                    <div class="step active">
                        <div class="step-circle">1</div>
                        <div class="step-label">Détails du produit</div>
                    </div>
                    <div class="step">
                        <div class="step-circle">2</div>
                        <div class="step-label">Estimation</div>
                    </div>
                    <div class="step">
                        <div class="step-circle">3</div>
                        <div class="step-label">Informations personnelles</div>
                    </div>
                    <div class="step">
                        <div class="step-circle">4</div>
                        <div class="step-label">Confirmation</div>
                    </div>
                </div>
                
                <div class="card card-estimation mb-5">
                    <div class="card-header gradient-bg text-white py-4">
                        <h2 class="h4 mb-0"><i class="bi bi-calculator me-2"></i> Estimation AI</h2>
                    </div>
                    <div class="card-body p-4">
                        <form id="estimationForm" action="traitement_revente.php" method="post">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Produit gaming</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i class="bi bi-controller"></i></span>
                                            <select name="produit" class="form-select" id="productSelect" required>
                                                <option value="">-- Sélectionnez votre produit --</option>
                                                <option value="PlayStation 5">PlayStation 5</option>
                                                <option value="Manette sans fil">Manette sans fil</option>
                                                <option value="PC Gaming">PC Gaming</option>
                                                <option value="PC Portable Gaming">PC Portable Gaming</option>
                                                <option value="Casque Gaming">Casque Gaming</option>
                                                <option value="Clavier Mécanique">Clavier Mécanique</option>
                                                <option value="Souris Gaming">Souris Gaming</option>
                                                <option value="Écran Gaming">Écran Gaming</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Marque</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i class="bi bi-tag"></i></span>
                                            <select name="marque" class="form-select" id="brandSelect" required>
                                                <option value="">-- Sélectionnez la marque --</option>
                                                <!-- Options will be populated by JavaScript based on product selection -->
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Modèle</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i class="bi bi-upc-scan"></i></span>
                                            <input type="text" name="modele" class="form-control" placeholder="Modèle exact du produit" required>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Année d'achat</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i class="bi bi-calendar3"></i></span>
                                            <select name="annee" class="form-select" required>
                                                <option value="">-- Sélectionnez l'année --</option>
                                                <?php 
                                                $currentYear = date("Y");
                                                for ($year = $currentYear; $year >= $currentYear - 10; $year--) {
                                                    echo "<option value='$year'>$year</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">État du produit</label>
                                        <div class="btn-group w-100" role="group" aria-label="Basic radio toggle button group">
                                            <input type="radio" class="btn-check" name="etat" id="etat1" value="Comme neuf" autocomplete="off" required>
                                            <label class="btn btn-outline-primary" for="etat1">Comme neuf</label>
                                            
                                            <input type="radio" class="btn-check" name="etat" id="etat2" value="Bon état" autocomplete="off">
                                            <label class="btn btn-outline-primary" for="etat2">Bon état</label>
                                            
                                            <input type="radio" class="btn-check" name="etat" id="etat3" value="Acceptable" autocomplete="off">
                                            <label class="btn btn-outline-primary" for="etat3">Acceptable</label>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Fonctionnalités</label>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="fonctionnalites[]" value="Fonctionne parfaitement" id="fonc1" checked>
                                            <label class="form-check-label" for="fonc1">Fonctionne parfaitement</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="fonctionnalites[]" value="Écran intact" id="fonc2">
                                            <label class="form-check-label" for="fonc2">Écran intact</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="fonctionnalites[]" value="Accessoires inclus" id="fonc3">
                                            <label class="form-check-label" for="fonc3">Accessoires inclus</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="fonctionnalites[]" value="Boîte d'origine" id="fonc4">
                                            <label class="form-check-label" for="fonc4">Boîte d'origine</label>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Défauts visibles</label>
                                        <textarea name="defauts" class="form-control" rows="3" placeholder="Rayures, boutons défectueux, etc."></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-bold">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" placeholder="votre@email.com" required>
                                </div>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-lightning-charge-fill me-2"></i> Obtenir mon estimation
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="text-center p-4 bg-white rounded-3 h-100">
                            <div class="feature-icon mx-auto">
                                <i class="bi bi-currency-euro"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Estimation précise</h5>
                            <p class="text-muted mb-0">Notre algorithme analyse des milliers de transactions pour vous offrir le meilleur prix.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-4 bg-white rounded-3 h-100">
                            <div class="feature-icon mx-auto">
                                <i class="bi bi-truck"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Expédition gratuite</h5>
                            <p class="text-muted mb-0">Nous prenons en charge les frais d'expédition pour tous nos clients.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-4 bg-white rounded-3 h-100">
                            <div class="feature-icon mx-auto">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Paiement sécurisé</h5>
                            <p class="text-muted mb-0">Votre transaction est 100% sécurisée avec notre système de paiement.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Product brands mapping
        const productBrands = {
            "PlayStation 5": ["Sony", "Autre"],
            "Manette sans fil": ["Sony", "Microsoft", "Nintendo", "Razer", "Logitech", "Autre"],
            "PC Gaming": ["Alienware", "ASUS ROG", "MSI", "HP Omen", "Acer Predator", "Autre"],
            "PC Portable Gaming": ["Alienware", "ASUS ROG", "MSI", "Razer", "Acer Predator", "Autre"],
            "Casque Gaming": ["SteelSeries", "HyperX", "Razer", "Logitech", "Corsair", "Autre"],
            "Clavier Mécanique": ["Corsair", "Razer", "Logitech", "SteelSeries", "HyperX", "Autre"],
            "Souris Gaming": ["Logitech", "Razer", "SteelSeries", "Corsair", "HyperX", "Autre"],
            "Écran Gaming": ["ASUS", "Acer", "BenQ", "MSI", "LG", "Autre"]
        };
        
        // Update brand options when product changes
        document.getElementById('productSelect').addEventListener('change', function() {
            const product = this.value;
            const brandSelect = document.getElementById('brandSelect');
            
            // Clear existing options
            brandSelect.innerHTML = '<option value="">-- Sélectionnez la marque --</option>';
            
            // Add new options based on product
            if (product && productBrands[product]) {
                productBrands[product].forEach(brand => {
                    const option = document.createElement('option');
                    option.value = brand;
                    option.textContent = brand;
                    brandSelect.appendChild(option);
                });
            }
        });
    </script>
</body>
</html>