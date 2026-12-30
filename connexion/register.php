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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) (isset($_POST['username']) ? $_POST['username'] : ''));
    $email = trim((string) (isset($_POST['email']) ? $_POST['email'] : ''));
    $password = trim((string) (isset($_POST['password']) ? $_POST['password'] : ''));

    if ($username === '' || $email === '' || $password === '') {
        $error = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Adresse email invalide.";
    } else {
        try {
            $db = getDatabaseConnection();
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $db->prepare(
                'INSERT INTO users (username, email, password) VALUES (:username, :email, :password)'
            );
            $stmt->execute([
                ':username' => $username,
                ':email'    => $email,
                ':password' => $hashedPassword,
            ]);

            $success = "Inscription réussie ! Vous pouvez\ndésormais vous connecter.";
        } catch (PDOException $exception) {
            if ((string) $exception->getCode() === '23000') {
                $error = "Ce nom d'utilisateur ou\ncet email existe déjà.";
            } else {
                error_log('Erreur SQL register.php : ' . $exception->getMessage());
                $error = "Erreur technique lors de l'inscription.";
            }
        } catch (Throwable $exception) {
            error_log('Erreur register.php : ' . $exception->getMessage());
            $error = "Erreur technique lors de l'inscription.";
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Location: register.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Inscription</title>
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

            <h2>Register</h2>
            <form action="register.php" method="post">
                <div class="inputBx">
                    <input type="text" name="username" placeholder="Nom d'utilisateur" required>
                    <br><br>
                </div>
                <div class="inputBx">
                    <input type="email" name="email" placeholder="Adresse email" required>
                    <br><br>
                </div>
                <div class="inputBx">
                    <input type="password" name="password" placeholder="Mot de passe" required>
                    <br><br>
                </div>
                <div class="inputBx">
                    <input type="submit" style="font-weight: bold;" value="S'inscrire">
                    <br><br>
                </div>
            </form>
            <div class="links">
                <p>Déjà un compte ?</p>
                <a href="login.php">Se connecter</a>
            </div>
        </div>
    </div>
</body>
</html>