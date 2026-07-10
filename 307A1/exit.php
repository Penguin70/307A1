<?php
session_start();
define('QUIZ_CORE_ONLY', true);
require_once 'quiz.php';

$nickname = $_SESSION['nickname'] ?? 'Guest';
$points = getCurrentGamePoints();
if (!empty($nickname)) {
    updateLeaderboard($nickname, $points);
}

session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Finished</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Game Finished</h1>
        <p>Player: <strong><?= htmlspecialchars($nickname) ?></strong></p>
        <p>Total points from all games: <strong><?= (int) getLifetimePoints($nickname) ?></strong></p>
        <p><a href="index.php">Start a new game</a></p>
    </div>
</body>
</html>
