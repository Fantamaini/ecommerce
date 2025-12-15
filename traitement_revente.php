<?php
date_default_timezone_set('Europe/Paris');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'vendor/phpmailer/phpmailer/src/Exception.php';
require 'vendor/phpmailer/phpmailer/src/PHPMailer.php';
require 'vendor/phpmailer/phpmailer/src/SMTP.php';
require 'vendor/autoload.php';

// Sécurité de base
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Récupération et sécurisation des données
    $produit = htmlspecialchars($_POST['produit']);
    $marque = htmlspecialchars($_POST['marque']);
    $modele = htmlspecialchars($_POST['modele']);
    $etat = htmlspecialchars($_POST['etat']);
    $annee = intval($_POST['annee']);
    $email = htmlspecialchars($_POST['email']);
    $defauts = htmlspecialchars($_POST['defauts']);
    $fonctionnalites = isset($_POST['fonctionnalites']) ? $_POST['fonctionnalites'] : array();
    
    // Génération d'un numéro de commande unique
    $numero_commande = 'GP-' . strtoupper(substr(md5(uniqid()), 0, 8));
    $date_limite = date('d/m/Y', strtotime('+15 days'));
    
    // Base de données des prix
    $prix_base = array(
        "PlayStation " => 500,
        "Manette sans fil" => 70,
        "PC Gaming" => 1200,
        "PC Portable Gaming" => 1000,
        "Casque Gaming" => 150,
        "Clavier Mécanique" => 120,
        "Souris Gaming" => 80,
        "Écran Gaming" => 300
    );
    
    // Remplacer l'opérateur ?? par une vérification classique
    $base_price = isset($prix_base[$produit]) ? $prix_base[$produit] : $prix_base["PC Gaming"];
    
    // Coefficients selon l'état
    $coeff_etat = array(
        "Comme neuf" => 0.9,
        "Bon état" => 0.75,
        "Acceptable" => 0.6
    );
    
    // Remplacer l'opérateur ??
    $etat_coeff = isset($coeff_etat[$etat]) ? $coeff_etat[$etat] : 0.7;
    
    // Coefficients selon la marque
    $coeff_marque = array(
        "Sony" => 1.0,
        "Microsoft" => 1.0,
        "Nintendo" => 1.0,
        "Razer" => 1.1,
        "Logitech" => 1.05,
        "Alienware" => 1.15,
        "ASUS ROG" => 1.1,
        "MSI" => 1.05,
        "HP Omen" => 1.0,
        "Acer Predator" => 1.0,
        "SteelSeries" => 1.05,
        "HyperX" => 1.0,
        "Corsair" => 1.05,
        "ASUS" => 1.0,
        "Acer" => 0.95,
        "BenQ" => 0.95,
        "LG" => 0.9,
        "Autre" => 0.85
    );
    
    // Remplacer l'opérateur ??
    $marque_coeff = isset($coeff_marque[$marque]) ? $coeff_marque[$marque] : 1.0;
    
    // Calcul de l'âge du produit
    $annee_actuelle = date("Y");
    $age = $annee_actuelle - $annee;
    $coeff_age = 1 - (0.1 * $age); // -10% par an
    if ($coeff_age < 0.5) $coeff_age = 0.5; // Minimum 50% du prix
    
    // Calcul du prix estimé
    $prix_estime = $base_price * $etat_coeff * $marque_coeff * $coeff_age;
    
    // Ajustement selon les fonctionnalités
    foreach ($fonctionnalites as $fonc) {
        switch ($fonc) {
            case "Fonctionne parfaitement":
                break; // déjà pris en compte dans l'état
            case "Écran intact":
                $prix_estime *= 1.05;
                break;
            case "Accessoires inclus":
                $prix_estime *= 1.1;
                break;
            case "Boîte d'origine":
                $prix_estime *= 1.05;
                break;
        }
    }
    
    // Réduction pour défauts
    if (!empty($defauts)) {
        $prix_estime *= 0.95; // -5% si défauts signalés
    }
    
    // Prix minimum
    $prix_estime = max(20, $prix_estime);
    $prix_estime = round($prix_estime, 2);
    
    // Envoi d'email au client
    $mail = new PHPMailer(true);
    
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'compscie95@gmail.com';
        $mail->Password = 'tntqytqmkaayhovd';
       $mail->SMTPSecure = 'tls';

        $mail->Port = 587;
        
        $mail->setFrom('compscie95@gmail.com', 'Gamepad Revente');
        $mail->addAddress($email);
        $mail->addBCC('compscie95@gmail.com'); // Copie cachée pour vous
        
        $mail->isHTML(true);
        $mail->Subject = 'Votre estimation Gamepad - ' . $numero_commande;
        
        // Construction du corps du mail
        $fonctionnalites_liste = !empty($fonctionnalites) ? 
            '<ul><li>' . implode('</li><li>', $fonctionnalites) . '</li></ul>' : 
            '<p>Aucune fonctionnalité supplémentaire signalée</p>';
        
        $etat_class = strtolower(str_replace(' ', '-', $etat));
        
        $mail->Body = "
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #6c5ce7; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
                .content { background-color: #f9f9f9; padding: 20px; border-radius: 0 0 8px 8px; }
                .price { font-size: 28px; color: #6c5ce7; font-weight: bold; text-align: center; margin: 20px 0; }
                .btn-accept { 
                    display: inline-block; 
                    background-color: #6c5ce7; 
                    color: white; 
                    padding: 12px 24px; 
                    text-decoration: none; 
                    border-radius: 50px; 
                    font-weight: bold; 
                    margin: 20px auto; 
                    text-align: center;
                }
                .details { margin-top: 20px; }
                .badge { 
                    display: inline-block; 
                    padding: 5px 10px; 
                    border-radius: 20px; 
                    font-size: 12px; 
                    font-weight: bold; 
                }
                .badge-new { background-color: #d1fae5; color: #065f46; }
                .badge-good { background-color: #dbeafe; color: #1e40af; }
                .badge-acceptable { background-color: #fee2e2; color: #991b1b; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Votre estimation Gamepad</h1>
                </div>
                <div class='content'>
                    <p>Bonjour,</p>
                    <p>Nous avons analysé les informations concernant votre produit et voici notre estimation :</p>
                    
                    <div class='details'>
                        <h3>Détails du produit</h3>
                        <p><strong>Produit :</strong> $produit</p>
                        <p><strong>Marque :</strong> $marque</p>
                        <p><strong>Modèle :</strong> $modele</p>
                        <p><strong>État :</strong> <span class='badge badge-$etat_class'>$etat</span></p>
                        <p><strong>Année d'achat :</strong> $annee</p>
                        <p><strong>Fonctionnalités :</strong> $fonctionnalites_liste</p>
                        <p><strong>Défauts signalés :</strong> " . (!empty($defauts) ? $defauts : 'Aucun') . "</p>
                    </div>
                    
                    <div class='price'>
                        Prix estimé : $prix_estime €
                    </div>
                    
                    <p>Cette estimation est valable jusqu'au $date_limite.</p>
                    
                    <div style='text-align: center;'>
                        <a href='http://localhost/Ecommerce_B2/ecommerce/acceptation.php?ref=$numero_commande&email=" . urlencode($email) . "' class='btn-accept'>Accepter cette offre</a>
                    </div>
                    
                    <p>Si vous acceptez cette offre, vous serez redirigé vers un formulaire sécurisé pour finaliser la transaction.</p>
                    
                    <p>Cordialement,<br>L'équipe Gamepad</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        $mail->send();
        
        // Redirection vers une page de confirmation
      header("Location: confirmation_estimation.php?ref=$numero_commande&price=$prix_estime&email=".urlencode($email));
        exit();
        
    } catch (Exception $e) {
        echo "Erreur d'envoi : {$mail->ErrorInfo}";
    }
}
?>