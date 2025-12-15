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
    // Récupération des données
    $numero_commande = htmlspecialchars($_POST['numero_commande']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $telephone = htmlspecialchars($_POST['telephone']);
    $adresse = htmlspecialchars($_POST['adresse']);
    $code_postal = htmlspecialchars($_POST['code_postal']);
    $ville = htmlspecialchars($_POST['ville']);
    $pays = htmlspecialchars($_POST['pays']);
    $prix_estime = htmlspecialchars($_POST['prix_estime']);
    
    // Dans une vraie application, vous devriez ici:
    // 1. Valider les données de la carte bancaire (avec un service comme Stripe)
    // 2. Stocker la commande en base de données
    // 3. Gérer le processus de revente
    
    // Ici, nous allons juste envoyer un email de confirmation
    
    // Date limite pour l'envoi
    $date_limite = date('d/m/Y', strtotime('+15 days'));
    
    // Envoi d'email de confirmation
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
        $mail->Subject = 'Confirmation de revente - ' . $numero_commande;
        
        // Construction du corps du mail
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
                .steps { margin-top: 30px; }
                .step { margin-bottom: 20px; padding-left: 25px; position: relative; }
                .step-number { 
                    position: absolute; 
                    left: 0; 
                    top: 0;
                    width: 20px;
                    height: 20px;
                    background-color: #6c5ce7;
                    color: white;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 12px;
                    font-weight: bold;
                }
                .step-title { font-weight: bold; margin-bottom: 5px; }
                .step-desc { font-size: 14px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Confirmation de revente</h1>
                </div>
                <div class='content'>
                    <p>Bonjour $prenom,</p>
                    <p>L'offre qui vous a été faite pour votre produit, numéro de commande : <strong>$numero_commande</strong>, est garantie jusqu'au <strong>$date_limite</strong>.</p>
                    
                    <div class='price'>
                        Montant : $prix_estime €
                    </div>
                    
                    <div class='steps'>
                        <h3>Suivez ces étapes pour obtenir vos $prix_estime € le plus rapidement possible :</h3>
                        
                        <div class='step'>
                            <div class='step-number'>1</div>
                            <div class='step-title'>Préparez votre produit</div>
                            <div class='step-desc'>
                                <ul>
                                    <li>Réinitialisez votre appareil (cette étape est obligatoire pour les consoles et PC)</li>
                                    <li>Retirez toutes vos données personnelles</li>
                                    <li>Rassemblez les accessoires d'origine si possible</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class='step'>
                            <div class='step-number'>2</div>
                            <div class='step-title'>Prenez des photos</div>
                            <div class='step-desc'>
                                Prenez des photos de votre appareil sous tous les angles et de l'état général. Ces photos seront requises en cas de litige.
                            </div>
                        </div>
                        
                        <div class='step'>
                            <div class='step-number'>3</div>
                            <div class='step-title'>Recevez votre kit d'expédition</div>
                            <div class='step-desc'>
                                Nous vous avons envoyé un kit d'expédition comprenant tout le matériel nécessaire pour emballer votre appareil et une étiquette d'expédition prépayée. Il arrivera dans les 4 jours ouvrés.
                            </div>
                        </div>
                        
                        <div class='step'>
                            <div class='step-number'>4</div>
                            <div class='step-title'>Expédiez votre produit</div>
                            <div class='step-desc'>
                                Collez votre étiquette d'expédition gratuite sur le colis et déposez-le dans un point de dépôt partenaire. Vous recevrez une confirmation par email dès réception.
                            </div>
                        </div>
                        
                        <div class='step'>
                            <div class='step-number'>5</div>
                            <div class='step-title'>Recevez votre paiement</div>
                            <div class='step-desc'>
                                Après vérification de l'état de votre produit (sous 48h), nous procéderons au virement sur votre compte bancaire.
                            </div>
                        </div>
                    </div>
                    
                    <p style='margin-top: 30px;'><strong>Adresse d'expédition :</strong><br>
                    Gamepad Revente<br>
                    Centre de traitement<br>
                    123 Rue du Gaming<br>
                    75000 Paris, France</p>
                    
                    <p>Vous avez une question ? Consultez notre <a href='#'>FAQ</a> ou contactez notre <a href='#'>service client</a>.</p>
                    
                    <p>Cordialement,<br>L'équipe Gamepad</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        $mail->send();
        
        // Redirection vers une page de remerciement
        header("Location: merci_revente.php?ref=$numero_commande");
        exit();
        
    } catch (Exception $e) {
        echo "Erreur d'envoi : {$mail->ErrorInfo}";
    }
}
?>