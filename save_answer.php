<?php
session_start();
require 'db_connect.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "User not logged in"]);
    exit;
}

$user_id = $_SESSION['user_id'];
$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['answers']) || empty($data['answers'])) {
    echo json_encode(["status" => "error", "message" => "No answers received"]);
    exit;
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        INSERT INTO user_answers (user_id, question, answer, tech_score, comm_score, grammar_score, created_at)
        VALUES (?, ?, ?, ?, ?, ?, NOW())
    ");

    foreach ($data['answers'] as $a) {
        $question = trim($a['question'] ?? '');
        $answer = trim($a['answer'] ?? '');

        if (!empty($question) && !empty($answer)) {

            // === Simple AI-like scoring ===

            // --- Technical scoring ---
            $tech_score = 0;
            $keywords = ['python', 'java', 'html', 'css', 'ai', 'machine learning', 'database', 'network', 'algorithm'];
            foreach ($keywords as $word) {
                if (stripos($answer, $word) !== false) {
                    $tech_score += 2;
                }
            }
            $tech_score = min(10, $tech_score); // max 10 marks

            // --- Communication scoring ---
            $comm_score = 0;
            $phrases = ['in my opinion', 'i think', 'as per my understanding', 'for example', 'to conclude'];
            foreach ($phrases as $phrase) {
                if (stripos($answer, $phrase) !== false) {
                    $comm_score += 2;
                }
            }
            // small bonus for long, structured answers
            $word_count = str_word_count($answer);
            if ($word_count > 50) $comm_score += 2;
            $comm_score = min(10, $comm_score);

            // --- Grammar scoring ---
            $grammar_score = 10;
            if (preg_match_all('/[.!?]/', $answer, $matches) < 1) $grammar_score -= 2;
            if (preg_match('/\b(i|im|dont|cant|wont)\b/i', $answer)) $grammar_score -= 2;
            $grammar_score = max(0, $grammar_score);

            // Insert into DB
            $stmt->execute([$user_id, $question, $answer, $tech_score, $comm_score, $grammar_score]);
        }
    }

    $pdo->commit();
    echo json_encode(["status" => "success", "message" => "Answers saved successfully"]);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
