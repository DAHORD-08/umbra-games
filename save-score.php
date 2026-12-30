<?php
header('Content-Type: application/json; charset=utf-8');

session_start();

$configPath = null;
foreach ([__DIR__ . '/config.php', dirname(__DIR__) . '/config.php', dirname(__DIR__, 2) . '/config.php'] as $candidate) {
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

if (!isset($_SESSION['id'])) {
    http_response_code(401);
    echo json_encode(["error" => "Non connecté"]);
    exit;
}
$userId = (int) $_SESSION['id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "Méthode non autorisée"]);
    exit;
}

// Lire le JSON envoyé
$input = json_decode(file_get_contents("php://input"), true);

if (!isset($input['score']) || !is_numeric($input['score']) || (int) $input['score'] <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Score manquant ou invalide"]);
    exit;
}

$score = intval($input['score']);

try {
    $pdo = getDatabaseConnection();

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
} catch (Throwable $e) {
    error_log('Erreur save-score.php : ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(["error" => "Erreur technique"]);
}
