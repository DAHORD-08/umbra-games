<?php
header('Content-Type: application/json; charset=utf-8');

// ⚡ Utilisateur forcé pour test (tu changeras après pour $_SESSION['id'] quand ton système de login sera prêt)
$userId = 1;

// Connexion à la BDD
$host = "localhost";       // à adapter
$dbname = "ajnwmvnl_umabra-games_reset_password";   // à adapter
$dbuser = "ajnwmvnl_umabra-games_reset_password";          // à adapter
$dbpass = "Boub@s2008";              // à adapter

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $dbuser, $dbpass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    echo json_encode(["error" => "Connexion BDD échouée: " . $e->getMessage()]);
    exit;
}

// Lire le JSON envoyé
$input = json_decode(file_get_contents("php://input"), true);

if (!$input || !isset($input['score'])) {
    echo json_encode(["error" => "Score manquant"]);
    exit;
}

$score = intval($input['score']);

try {
    // Récupérer l'ancien best_time_game1
    $stmt = $pdo->prepare("SELECT best_time_game1 FROM users WHERE id = :id");
    $stmt->execute([":id" => $userId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        echo json_encode(["error" => "Utilisateur introuvable"]);
        exit;
    }

    $oldBest = $row['best_time_game1'];

    // Si pas encore de temps ou si le nouveau score est meilleur (plus petit)
    if ($oldBest === null || $score < $oldBest) {
        $update = $pdo->prepare("UPDATE users SET best_time_game1 = :score WHERE id = :id");
        $update->execute([":score" => $score, ":id" => $userId]);

        echo json_encode([
            "success" => "Nouveau record enregistré !",
            "score" => $score
        ]);
    } else {
        echo json_encode([
            "success" => "Score enregistré mais pas de nouveau record",
            "score" => $score,
            "best" => $oldBest
        ]);
    }
} catch (Exception $e) {
    echo json_encode(["error" => "Erreur SQL: " . $e->getMessage()]);
}
