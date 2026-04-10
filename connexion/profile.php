<?php
session_start();

// Inclure l'autoloader de Composer pour PHPMailer
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['user'];
$success = '';
$error = '';

try {
    // Configuration de la base de données MySQL
    $servername = "localhost";
    $username_bdd = "ajnwmvnl_umabra-games_reset_password";
    $password_bdd = "Boub@s2008"; // Assurez-vous que c'est le bon mot de passe
    $dbname = "ajnwmvnl_umabra-games_reset_password";
    
    $db = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username_bdd, $password_bdd);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Modifier la requête pour aussi récupérer les meilleurs scores de l'agent
    $stmt = $db->prepare("SELECT *, best_time_game1, best_time_game2, best_time_game3 FROM users WHERE username = :username");
    $stmt->bindParam(":username", $username, PDO::PARAM_STR);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        session_destroy();
        header("Location: login.php");
        exit();
    }
    
    // Fonction pour formater le temps en MM:SS
    function formatTime($seconds) {
        if ($seconds === null) return "N/A";
        $minutes = floor($seconds / 60);
        $seconds_part = $seconds % 60;
        return str_pad($minutes, 2, '0', STR_PAD_LEFT) . ":" . str_pad($seconds_part, 2, '0', STR_PAD_LEFT);
    }

    // --- NOUVEAU : Logique pour envoyer le lien de modification de mot de passe ---
    if (isset($_GET['action']) && $_GET['action'] === 'change_password') {
        $token = bin2hex(random_bytes(32));
        $expiry = date("Y-m-d H:i:s", time() + 3600); // 1 heure d'expiration

        $stmt = $db->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (:user_id, :token, :expires_at)");
        $stmt->bindParam(':user_id', $user['id']);
        $stmt->bindParam(':token', $token);
        $stmt->bindParam(':expires_at', $expiry);
        $stmt->execute();

        $resetLink = "https://umbra-games.x10.mx/connexion/reset_password.php?token=" . $token;

        $mail = new PHPMailer(true);
        try {
            $mail->CharSet = 'UTF-8';
            $mail->isSMTP();
            $mail->Host       = 'localhost';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'no-reply@umbra-games.x10.mx';
            $mail->Password   = 'Boub@s2008'; // Mot de passe de l'email no-reply
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            
            $mail->SMTPOptions = ['ssl' => ['verify_peer' => false, 'verify_peer_name' => false, 'allow_self_signed' => true]];

            $mail->setFrom('no-reply@umbra-games.x10.mx', 'UMBRA-Games Team');
            $mail->addAddress($user['email'], htmlspecialchars($user['username']));

            $mail->isHTML(true);
                    $mail->Subject = "Modification de votre mot de passe UMBRA-Games";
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
                                <h1>Modification de votre mot de passe</h1>
                            </div>
                            <div class="content">
                                <p>Bonjour ' . htmlspecialchars($user['username']) . ',</p>
                                <p>Vous avez demandé à modifier votre mot de passe pour votre compte. Cliquez sur le bouton ci-dessous pour continuer.</p>
                                <a href="' . htmlspecialchars($resetLink) . '" class="button" style="color:white; text-decoration:none;">Modifier mon mot de passe</a>
                                <p>Ce lien expirera dans une heure. Si vous n\'avez pas demandé cette modification, veuillez ignorer cet e-mail.</p>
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
            $success = "Un e-mail de modification a\nété envoyé à " . htmlspecialchars($user['email']) . ".";
        } catch (Exception $e) {
            $error = "Une erreur est survenue lors\nde l'envoi de l'e-mail.\nErreur : {$mail->ErrorInfo}";
        }
    }

} catch (PDOException $e) {
    $error = "Erreur : " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Tableau de bord</title>
  <link rel="icon" href="../assets/img/logo.png" type="image/png">
<style>
    /* Style pour le bouton de retour */
    .back-button {
        display: inline-flex;
        align-items: center;
        gap: 8px; /* Espace entre l'icône et le texte */
        margin-bottom: 20px; /* Espace en dessous du bouton */
        color: #0AE669;
        font-size: 1.2rem; /* Taille de police ajustée */
        text-decoration: none;
        transition: color 0.3s ease;
    }
    .back-button:hover {
        color: #199C8C;
    }
    .message {
        padding: 10px;
        border-radius: 5px;
        color: white;
        text-align: center;
        margin: 10px auto;
        width: 80%;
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
      width: 80%;
      text-align: center;
      justify-content: center;
      display: flex;
    }

    .success {
      background-color: #4CAF50;
    }

    .error {
      background-color: #f44336;
    }
</style>
</head>
<body>
    <div class="log">
      
      <a href="../index.php" class="back-button">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
              <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
          </svg>Accueil
      </a>
      
      <?php if ($success): ?><p class="message success"><?php echo nl2br(htmlspecialchars($success)); ?></p><?php endif; ?>
      <?php if ($error): ?><p class="message error"><?php echo nl2br(htmlspecialchars($error)); ?></p><?php endif; ?>

      <h2>Bonjour, <?php echo htmlspecialchars($user['username']); ?> !</h2>
      <div class="profile-header">
        <h2>ID-AGENT</h2>
      </div>

      <div class="profile-body">
        
        <div class="profile-avatar-container">
            <div class="profile-avatar"></div>
            <h3 style="margin-bottom: 15px;"><?php echo htmlspecialchars($user['username']); ?></h3>
            <div class="status-bar">
                <span class="status-text" style="margin-bottom: 10px;">STATUT: ACTIF</span>
            </div>
        </div>
        
        <div class="scores-section" style="margin-bottom: 20px;">
            <div class="score-item">
                <div class="score-label">UMBRA</div>
                <div class="score-value"><?= formatTime($user['best_time_game1']) ?></div>
            </div>
            <div class="score-item">
                <div class="score-label">CHIMERA</div>
                <div class="score-value"><?= formatTime($user['best_time_game2']) ?></div>
            </div>
            <div class="score-item">
                <div class="score-label">PHENIX</div>
                <div class="score-value"><?= formatTime($user['best_time_game3']) ?></div>
            </div>
        </div>

        <div class="profile-details">
            <div class="detail-item">
                <span class="label">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414.05 3.555zM0 4.697v7.104l5.803-3.558L0 4.697zM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586l-1.239-.757zm3.436-.586L16 11.801V4.697l-5.803 3.558z"/></svg>
                    EMAIL
                </span>
                <span class="value" style="margin-left: 15px;"><?php echo htmlspecialchars($user['email']); ?></span>
            </div>
            <div class="detail-item">
                <span class="label">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/></svg>
                    RECRUTEMENT
                </span>
                <span class="value" style="margin-left: 15px;"><?php echo date("d/m/Y", strtotime($user['created_at'])); ?></span>
            </div>
            <div class="detail-item password-line">
                <span class="label">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/></svg>
                    MOT DE PASSE
                </span>
                <span class="value">************</span>
                <a href="profile.php?action=change_password" style="margin-left: 15px; color: #0AE669; text-decoration: none;">Modifier</a>
            </div>
        </div>

      <div class="profile-actions">
        <a href="logout.php" class="button-secondary" style="margin-bottom: 7px;">Déconnexion</a>
        <a href="#" id="lancer-mission-btn" class="button-primary">Lancer une Mission</a>
      </div>
      
      <div id="mission-buttons" style="display: none;" class="profile-actions-secondary">
          <a href="../jeu1/portail.html?newgame=true" class="button-secondary button-game-1">UMBRA</a>
          <a href="../index.html#details-game-2" class="button-secondary button-game-2">CHIMERA</a>
          <a href="../index.html#details-game-3" class="button-secondary button-game-3">PHENIX</a>
      </div>

      </div>
    </div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const lancerMissionBtn = document.getElementById('lancer-mission-btn');
        const missionButtonsContainer = document.getElementById('mission-buttons');

        lancerMissionBtn.addEventListener('click', function(event) {
            event.preventDefault();

            if (missionButtonsContainer.style.display === 'none' || missionButtonsContainer.style.display === '') {
                missionButtonsContainer.style.display = 'flex';
                lancerMissionBtn.textContent = 'Fermer les Missions';
            } else {
                missionButtonsContainer.style.display = 'none';
                lancerMissionBtn.textContent = 'Lancer une Mission';
            }
        });
    });
</script>

</body>
</html>