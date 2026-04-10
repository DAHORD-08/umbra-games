<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Inclure l'autoloader de Composer pour PHPMailer
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));

    if (empty($email)) {
        $error = "Veuillez entrer une adresse email.";
    } else {
        try {
            // Configuration de la base de données MySQL
            $servername = "localhost"; // ex: localhost ou un nom d'hôte spécifique
            $username = "ajnwmvnl_umabra-games_reset_password";
            $password = "Boub@s2008";
            $dbname = "ajnwmvnl_umabra-games_reset_password";

            $db = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $db->prepare("SELECT id, username FROM users WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                $token = bin2hex(random_bytes(32));
                $expiry = date("Y-m-d H:i:s", time() + 3600);

                // La table password_resets doit être déjà créée dans votre base de données MySQL
                $stmt = $db->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (:user_id, :token, :expires_at)");
                $stmt->bindParam(':user_id', $user['id']);
                $stmt->bindParam(':token', $token);
                $stmt->bindParam(':expires_at', $expiry);
                $stmt->execute();

                // Assurez-vous de remplacer par votre nom de domaine réel
                $resetLink = "https://umbra-games.x10.mx/connexion/reset_password.php?token=" . $token;

                $mail = new PHPMailer(true);

                try {
                    // --- NOUVEAU : Activation du mode de débogage SMTP ---
                    // Mettez cette ligne en commentaire une fois que tout fonctionne
                    // $mail->SMTPDebug = \PHPMailer\PHPMailer\SMTP::DEBUG_SERVER;

                    $mail->CharSet = 'UTF-8';
                    $mail->isSMTP();

                    // --- CONFIGURATION À METTRE À JOUR AVEC LES INFOS DE x10hosting ---
                    // Remplacez les valeurs ci-dessous par celles trouvées dans cPanel
                    $mail->Host       = 'localhost'; // Mettez ici le "Outgoing Server" de x10hosting
                    $mail->SMTPAuth   = true;
                    $mail->Username   = 'no-reply@umbra-games.x10.mx'; // Votre adresse email complète
                    $mail->Password   = 'Boub@s2008'; // Le mot de passe de CETTE adresse email

                    // Essayez d'abord cette configuration (TLS) qui est très courante
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port       = 587; 
                    
                    // Si la configuration TLS/587 ne marche pas, commentez-la et essayez celle-ci (SSL)
                    // $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                    // $mail->Port       = 465;

                    // IMPORTANT pour x10hosting et autres hébergeurs mutualisés
                    $mail->SMTPOptions = array(
                        'ssl' => array(
                            'verify_peer' => false,
                            'verify_peer_name' => false,
                            'allow_self_signed' => true
                        )
                    );

                    $mail->setFrom('no-reply@umbra-games.x10.mx', 'UMBRA-Games Team');
                    $mail->addAddress($email, htmlspecialchars($user['username']));

                    $mail->isHTML(true);
                    $mail->Subject = "Réinitialisation de votre mot de passe UMBRA-Games";
                    $message = '
                    <!DOCTYPE html>
                    <html lang="fr">
                    <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                        <style>
                            /* Styles en-ligne pour compatibilité maximale */
                            body {
                                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                                background-color: #f4f4f4;
                                margin: 0;
                                padding: 0;
                            }
                            .container {
                                max-width: 600px;
                                margin: 20px auto;
                                background-color: #ffffff;
                                padding: 20px;
                                border-radius: 8px;
                                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                            }
                            .header {
                                text-align: center;
                                padding-bottom: 20px;
                                border-bottom: 1px solid #eeeeee;
                            }
                            .header h1 {
                                margin: 0;
                                color: #151f28;
                            }
                            .content {
                                padding: 20px 0;
                                text-align: center;
                                color: #333333;
                                font-size: 16px;
                                line-height: 1.6;
                            }
                            .button {
                                display: inline-block;
                                padding: 12px 24px;
                                margin: 20px 0;
                                font-size: 16px;
                                color: #ffffff;
                                background-color: #0AE669; /* Couleur de votre charte graphique */
                                text-decoration: none;
                                border-radius: 5px;
                            }
                            .footer {
                                text-align: center;
                                padding-top: 20px;
                                border-top: 1px solid #eeeeee;
                                font-size: 12px;
                                color: #999999;
                            }
                            /* Assurer la compatibilité mobile */
                            @media only screen and (max-width: 600px) {
                                .container {
                                    width: 100% !important;
                                }
                            }
                        </style>
                    </head>
                    <body>
                        <div class="container">
                            <div class="header">
                                <img src="https://umbra-games.x10.mx/assets/img/logo.png" alt="Logo UMBRA-Games" width="100" style="display: block; margin: 0 auto; margin-bottom: 10px;">
                                <h1>Réinitialisation de votre mot de passe</h1>
                            </div>
                            <div class="content">
                                <p>Bonjour ' . htmlspecialchars($user['username']) . ',</p>
                                <p>Nous avons reçu une demande de réinitialisation de mot de passe pour votre compte. Cliquez sur le bouton ci-dessous pour continuer.</p>
                                <a href="' . htmlspecialchars($resetLink) . '" class="button" style="color:white; text-decoration:none;">Réinitialiser mon mot de passe</a>
                                <p>Ce lien expirera dans une heure. Si vous n\'avez pas demandé cette réinitialisation, veuillez ignorer cet e-mail.</p>
                            </div>
                            <div class="footer">
                                <p>Ceci est un e-mail automatique, veuillez ne pas y répondre.</p>
                                <p>© ' . date("Y") . ' UMBRA-Games. Tous droits réservés.</p>
                            </div>
                        </div>
                    </body>
                    </html>';
                    
                    $mail->Body    = $message;

                    $mail->send();
                    $success = "Un lien de réinitialisation a été\nenvoyé à votre adresse email.";
                } catch (Exception $e) {
                    $error = "Une erreur est survenue lors de l'envoi de l'e-mail. Erreur : {$mail->ErrorInfo}";
                }

            } else {
                $error = "Cette adresse email\nn'est pas enregistrée.";
            }

        } catch (PDOException $e) {
            $error = "Erreur de base de données : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Mot de passe oublié</title>
  <link rel="icon" href="../assets/img/logo.png" type="image/png">
  <style>
    .square {
      position: relative;
      width: 750px; /* Adjusted width */
      height: 750px; /* Adjusted height */
      display: flex;
      justify-content: center;
      align-items: center;
      margin: auto;
    }
    .success,
    .error {
      margin-top: 10px;
      margin-bottom: 10px;
      padding: 10px;
      border-radius: 5px;
      text-align: center;
      color: #fff;
      font-weight: bold;
      width: 80%; /* Adjusted width for better responsiveness */
      text-align: center;
      justify-content: center;
      display: flex;
    }

    .success {
      background-color: #4CAF50; /* Vert */
    }

    .error {
      background-color: #f44336; /* Rouge */
    }
  </style>
</head>
<body>
  <div class="square">
    <i style="--clr:#063B4E;"></i>
    <i style="--clr:#0AE669;"></i>
    <i style="--clr:#199C8C;"></i>
    <div class="log">
      <?php if (isset($error)) { echo '<p class="error">' . nl2br(htmlspecialchars($error)) . '</p>'; } ?>
      <?php if (isset($success)) { echo '<p class="success">' . nl2br(htmlspecialchars($success)) . '</p>'; } ?>
      <h2>Mot de Passe Oublié</h2>

      <p>Entrez votre adresse email <br> pour réinitialiser votre mot de passe.</p>

      <form action="forgot_password.php" method="post">

        <div class="inputBx"> 

          <br>

          <input type="email" name="email" placeholder="Votre adresse email" required>

        </div>

        <div class="inputBx">     

          <br>   

          <input type="submit" style="font-weight: bold;" value="Envoyer">

        </div>

        <br>

      </form>

      <p>Retour à la page de <a href="login.php">Connexion</a></p>

    </div>

  </div>
</body>
</html>