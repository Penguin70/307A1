<?php
session_start();

$filename = 'leaderboard.txt';

if (isset($_SESSION['nickname']) && isset($_SESSION['overallScore'])) {
    $current_nickname = $_SESSION['nickname'];
    $current_score = $_SESSION['overallScore'];
    
    $data_row = $current_nickname . "|" . $current_score . "\n";
    
    file_put_contents($filename, $data_row, FILE_APPEND | LOCK_EX);
}

$leaderboard = [];

if (file_exists($filename)) {
    $lines = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    foreach ($lines as $line) {
        $parts = explode('|', $line);
        
        
        if (count($parts) == 2) {
            $nickname = trim($parts[0]);
            $score = (int)trim($parts[1]);
            
            
            if (!isset($leaderboard[$nickname]) || $score > $leaderboard[$nickname]) {
                $leaderboard[$nickname] = $score;
            }
        }
    }
}   

$sort_type = isset($_GET['sort']) ? $_GET['sort'] : 'score';

if ($sort_type === 'nm') {
    ksort($leaderboard);
} else {
    arsort($leaderboard);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Leaderboard</title>
</head>
<body>

    <h2>Leaderboard</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Player</th>
                <th>Score</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($leaderboard)): ?>
                <?php foreach ($leaderboard as $name => $score): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($name); ?></td>
                        <td><?php echo $score; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="2">No records found yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <p>
        <a href="leaderboard.php?sort=nm">Sort by Name</a> | 
        <a href="leaderboard.php?sort=score">Sort by Score</a>
    </p>

    <?php if (isset($_SESSION["nickname"])): ?>
        <a href="result.php">Return</a>
    <?php else: ?>
        <a href="index.php">Login to Play</a>
    <?php endif; ?>

</body>
</html>