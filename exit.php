<?php
session_start();

if (isset($_SESSION['nickname'])) {
    $final_nickname = $_SESSION['nickname'];
} else {
    $final_nickname = 'Guest';
}

if (isset($_SESSION['overallScore'])) {
    $final_score = $_SESSION['overallScore'];
} else {
    $final_score = 0;
}

if ($final_nickname !== 'Guest') {
    
    $filename = 'leaderboard.txt';
    
    $data_row = $final_nickname . "|" . $final_score . "\n";
    
    file_put_contents($filename, $data_row, FILE_APPEND | LOCK_EX);
}

session_unset();

session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Exit</title>
</head>
<body>

    <h1>Exit</h1>
    
    <p>NickName: <strong><?php echo htmlspecialchars($final_nickname); ?></strong></p>
    <p>Overall Score: <strong><?php echo $final_score; ?></strong></p>

    <hr>

    <p><a href="index.php">Start new Game</a></p>

</body>
</html>