<?php

define('QUIZ_CORE_ONLY', true);
require_once 'quiz.php';

$records = readLeaderboard();
$sortBy = $_GET['sort'] ?? 'score';

if ($sortBy === 'nickname') {
    ksort($records);
} else {
    arsort($records);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Leaderboard</h1>
        <p>Sort results by: <a href="leaderboard.php?sort=nickname">Nickname</a> | <a href="leaderboard.php?sort=score">Greatest Score</a></p>
        <?php if ($records): ?>
            <table class="leaderboard-table">
                <thead>
                    <tr>
                        <th>Player</th>
                        <th>Points</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $nickname => $score): ?>
                        <tr>
                            <td><?= htmlspecialchars($nickname) ?></td>
                            <td><?= (int) $score ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No scores have been recorded yet.</p>
        <?php endif; ?>
        <p class="links">
            <a href="index.php">New Game</a>
            <a href="exit.php">Exit</a>
        </p>
    </div>
</body>
</html>
