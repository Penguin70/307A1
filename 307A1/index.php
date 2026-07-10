<?php

define('QUIZ_CORE_ONLY', true);
require_once 'quiz.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nickname = trim($_POST['nickname'] ?? '');
    $topic = normalizeTopic($_POST['topic'] ?? 'math');
    if ($nickname !== '') {
        startNewGame($nickname);
        $_SESSION['quiz_topic'] = $topic;
        header('Location: quiz.php?topic=' . $topic);
        exit();
    }
}

$nickname = $_SESSION['nickname'] ?? '';
$selectedTopic = normalizeTopic($_GET['topic'] ?? 'math');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Game</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Quiz Adventure</h1>
        <p>Enter your nickname and choose the topic to begin a new game.</p>
        <form method="post">
            <label for="nickname">Nickname</label>
            <input type="text" id="nickname" name="nickname" required maxlength="30" value="<?= htmlspecialchars($nickname) ?>">
            <label for="topic">Choose Topic</label>
            <select id="topic" name="topic">
                <option value="math" <?= $selectedTopic === 'math' ? 'selected' : '' ?>>Math</option>
                <option value="sea_world" <?= $selectedTopic === 'sea_world' ? 'selected' : '' ?>>Sea World</option>
            </select>
            <button type="submit">Start Game</button>
        </form>
        <p class="links">
            <a href="leaderboard.php" class="text-link">View Leaderboard</a>
        </p>
    </div>
</body>
</html>
