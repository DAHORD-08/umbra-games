<?php
session_start();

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

$error = null;
$success = null;

if (isset($_GET['success']) && $_GET['success'] === 'password_reset') {
    $success = "Mot de passe mis à jour. Vous pouvez vous connecter.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) (isset($_POST['username']) ? $_POST['username'] : ''));
    $password = trim((string) (isset($_POST['password']) ? $_POST['password'] : ''));

    if ($username === '' || $password === '') {
        $error = "Tous les champs sont obligatoires.";
    } else {
        try {
            $db = getDatabaseConnection();

            $stmt = $db->prepare('SELECT id, username, password FROM users WHERE username = :username LIMIT 1');
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, (string) $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['id'] = (int) $user['id'];
                $_SESSION['user'] = (string) $user['username'];

                header('Location: dashboard.php');
                exit;
            }

            $error = "Nom d'utilisateur ou\nmot de passe incorrect.";
        } catch (Throwable $exception) {
            error_log('Erreur login.php : ' . $exception->getMessage());
            $error = "Erreur technique lors de la connexion.";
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
    <title>Login</title>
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

            <h2>Login</h2>
            <form action="login.php" method="post">
                <div class="inputBx">
                    <input type="text" name="username" placeholder="Nom d'utilisateur" required>
                    <br><br>
                </div>
                <div class="inputBx">
                    <input type="password" name="password" placeholder="Mot de passe" required>
                    <br><br>
                </div>
                <div class="inputBx">
                    <input type="submit" style="font-weight: bold;" value="Se connecter">
                    <br>
                </div>
            </form>
            <a href="forgot_password.php">Mot de passe oublié ?</a>
            <br>
            <div class="links">
                <p>Pas encore de compte ? </p> <a href="register.php">S'inscrire</a>
            </div>
        </div>
    </div>
</body>
</html>