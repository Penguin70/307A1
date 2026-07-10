<?php

define('QUIZ_CORE_ONLY', true);
require_once 'quiz.php';
ensurePlayer();

$result = $_SESSION['last_result'] ?? null;
$topic = $result['topic'] ?? 'math';
$topicLabel = $topic === 'sea_world' ? 'Sea World' : 'Math';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Quiz Result</h1>
        <p><strong><?= htmlspecialchars($_SESSION['nickname']) ?></strong>, your result for the <?= htmlspecialchars($topicLabel) ?> quiz is ready.</p>
        <ul>
            <li>Correct: <?= (int) ($result['correct'] ?? 0) ?></li>
            <li>Incorrect: <?= (int) ($result['incorrect'] ?? 0) ?></li>
            <li>Total points earned: <?= (int) ($result['quiz_points'] ?? 0) ?></li>
            <li>Overall points: <?= (int) ($result['overall_points'] ?? 0) ?></li>
        </ul>
        <h2>Choose your next step</h2>
        <div class="button-group">
            <a href="quiz.php?topic=math">Start Math Quiz</a>
            <a href="quiz.php?topic=sea_world">Start Sea World Quiz</a>
            <a href="leaderboard.php">View Leaderboard</a>
            <a href="exit.php">Exit</a>
        </div>
    </div>
</body>
</html>
