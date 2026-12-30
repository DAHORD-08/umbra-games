<?php
session_start();

$configPath = null;
foreach ([dirname(__DIR__) . '/config.php', dirname(__DIR__, 2) . '/config.php', __DIR__ . '/config.php'] as $candidate) {
    if (is_file($candidate)) {
        $configPath = $candidate;
        break;
    }
}
if ($configPath === null) {
    http_response_code(500);
    exit('Configuration serveur introuvable.');
}
require_once $configPath;

if (is_file(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

$success = '';
$error = '';
$user = null;
$_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(32));

try {
    $db = getDatabaseConnection();
    $stmt = $db->prepare(
        'SELECT id, username, email, created_at, best_time_game1, best_time_game2, best_time_game3
         FROM users WHERE id = :id'
    );
    $stmt->execute([':id' => (int) $_SESSION['id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        session_destroy();
        header('Location: login.php');
        exit;
    }
} catch (Throwable $exception) {
    error_log('Erreur profile.php : ' . $exception->getMessage());
    http_response_code(500);
    exit('Erreur technique. Réessayez plus tard.');
}

// Envoi du lien de modification du mot de passe
if ($_SERVER['REQUEST_METHOD'] === 'POST' && hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
    try {
        // Même format de jeton que forgot_password.php et reset_password.php
        $token = bin2hex(random_bytes(32));
        $insert = $db->prepare(
            'INSERT INTO password_resets (user_id, token, expires_at) VALUES (:user_id, :token, DATE_ADD(NOW(), INTERVAL 1 HOUR))'
        );
        $insert->execute([
            ':user_id'    => (int) $user['id'],
            ':token'      => $token,
        ]);

        $appConfig = getAppConfig();
        $resetLink = $appConfig['app']['base_url'] . '/connexion/reset_password.php?token=' . urlencode($token);
        sendPasswordResetMail((string) $user['email'], (string) $user['username'], $resetLink, true);
        $success = "Un e-mail de modification a\nété envoyé à " . $user['email'] . ".";
    } catch (Throwable $exception) {
        error_log('Erreur envoi profile.php : ' . $exception->getMessage());
        $error = "Une erreur est survenue lors\nde l'envoi de l'e-mail.";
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
                <div class="score-value"><?= formatGameTime(isset($user['best_time_game1']) ? (int) $user['best_time_game1'] : null) ?></div>
            </div>
            <div class="score-item">
                <div class="score-label">CHIMERA</div>
                <div class="score-value"><?= formatGameTime(isset($user['best_time_game2']) ? (int) $user['best_time_game2'] : null) ?></div>
            </div>
            <div class="score-item">
                <div class="score-label">PHENIX</div>
                <div class="score-value"><?= formatGameTime(isset($user['best_time_game3']) ? (int) $user['best_time_game3'] : null) ?></div>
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
                <form method="post" action="profile.php" style="display: inline;">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                    <button type="submit" style="margin-left: 15px; color: #0AE669; background: none; border: 0; padding: 0; font: inherit; cursor: pointer;">Modifier</button>
                </form>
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