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

$token = trim((string) (isset($_GET['token']) ? $_GET['token'] : ''));
$error = '';
$success = '';

if ($token === '') {
    http_response_code(400);
    exit('Jeton de réinitialisation manquant ou invalide.');
}

try {
    $db = getDatabaseConnection();

    $stmt = $db->prepare(
        'SELECT user_id FROM password_resets WHERE token = :token AND expires_at > NOW() LIMIT 1'
    );
    $stmt->execute([':token' => $token]);
    $reset = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$reset) {
        http_response_code(400);
        exit('Jeton de réinitialisation invalide ou expiré.');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $newPassword = trim((string) (isset($_POST['password']) ? $_POST['password'] : ''));

        if ($newPassword === '') {
            $error = 'Le mot de passe ne peut pas être vide.';
        } else {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

            $db->beginTransaction();
            try {
                $update = $db->prepare('UPDATE users SET password = :password WHERE id = :id');
                $update->execute([
                    ':password' => $hashedPassword,
                    ':id'       => (int) $reset['user_id'],
                ]);

                $delete = $db->prepare('DELETE FROM password_resets WHERE token = :token');
                $delete->execute([':token' => $token]);

                $db->commit();
            } catch (Throwable $txException) {
                $db->rollBack();
                throw $txException;
            }

            header('Location: login.php?success=password_reset');
            exit;
        }
    }
} catch (Throwable $exception) {
    error_log('Erreur reset_password.php : ' . $exception->getMessage());
    $error = 'Erreur technique lors de la réinitialisation.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Réinitialiser le mot de passe</title>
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
            <?php if ($error !== ''): ?>
                <p class="error"><?= nl2br(htmlspecialchars($error, ENT_QUOTES, 'UTF-8')) ?></p>
            <?php endif; ?>
            <?php if ($success !== ''): ?>
                <p class="success"><?= nl2br(htmlspecialchars($success, ENT_QUOTES, 'UTF-8')) ?></p>
            <?php endif; ?>

            <h2>Réinitialiser le mot de passe</h2>
            <form action="reset_password.php?token=<?= urlencode($token) ?>" method="post">
                <div class="inputBx">
                    <input type="password" name="password" placeholder="Nouveau mot de passe" required>
                    <br><br>
                </div>
                <div class="inputBx">
                    <input type="submit" style="font-weight: bold;" value="Mettre à jour le mot de passe">
                </div>
            </form>
            <div class="links">
                <p>Retour à la page de <a href="login.php">connexion</a></p>
            </div>
        </div>
    </div>
</body>
</html>