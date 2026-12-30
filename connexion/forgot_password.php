<?php
$configCandidates = [
    dirname(__DIR__) . '/config.php',
    dirname(__DIR__, 2) . '/config.php',
    __DIR__ . '/config.php',
];
$configPath = null;
foreach ($configCandidates as $candidate) {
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

$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) (isset($_POST['email']) ? $_POST['email'] : ''));

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Veuillez entrer une adresse email valide.";
    } else {
        try {
            $db = getDatabaseConnection();

            $stmt = $db->prepare('SELECT id, username, email FROM users WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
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

                sendPasswordResetMail((string) $user['email'], (string) $user['username'], $resetLink, false);
                $success = "Un lien de réinitialisation a été\nenvoyé à votre adresse email.";
            } else {
                $error = "Cette adresse email\nn'est pas enregistrée.";
            }
        } catch (Throwable $exception) {
            error_log('Erreur forgot_password.php : ' . $exception->getMessage());
            $error = "Une erreur est survenue lors de l'envoi de l'e-mail.";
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
            width: 750px;
            height: 750px;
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
            width: 80%;
            justify-content: center;
            display: flex;
        }
        .success { background-color: #4CAF50; }
        .error { background-color: #f44336; }
    </style>
</head>
<body>
    <div class="square">
        <i style="--clr:#063B4E;"></i>
        <i style="--clr:#0AE669;"></i>
        <i style="--clr:#199C8C;"></i>
        <div class="log">
            <?php if ($error !== null): ?>
                <p class="error"><?= nl2br(htmlspecialchars($error, ENT_QUOTES, 'UTF-8')) ?></p>
            <?php endif; ?>
            <?php if ($success !== null): ?>
                <p class="success"><?= nl2br(htmlspecialchars($success, ENT_QUOTES, 'UTF-8')) ?></p>
            <?php endif; ?>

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