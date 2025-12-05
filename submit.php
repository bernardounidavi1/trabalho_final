<?php
require_once __DIR__.'/inc/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$pdo = getPDO();
$scores = $_POST['score'] ?? [];
$feedback = isset($_POST['feedback']) ? sanitize($_POST['feedback']) : null;

try {
    $pdo->beginTransaction();

    foreach ($scores as $qid => $score) {
        $stmt = $pdo->prepare("
            INSERT INTO evaluations (sector_id, question_id, device_id, score, feedback)
            VALUES (NULL, ?, NULL, ?, ?)
        ");
        $stmt->execute([
            $qid,
            (int)$score,
            $feedback
        ]);
    }

    $pdo->commit();

    echo "<h1>Obrigado pela avaliação!</h1>";

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    die('Erro ao salvar: ' . $e->getMessage());
}
