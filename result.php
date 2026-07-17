<?php
session_start();

if (!isset($_SESSION["nickname"])) {
    header("Location: index.php");
    exit;
}

$num_correct = 0;
$num_incorrect = 0;

$category = $_SESSION["category"];
$selectedQuestions = $_SESSION["selectedQuestions"];

for ($i = 0; $i < 3; $i++) {
    $userAnswer = isset($_POST["answer$i"]) ? trim($_POST["answer$i"]) : "";

    $parts = explode("|", $selectedQuestions[$i]);

    if ($category == "math") {
        $correctAnswer = trim($parts[1]);
        
        if ($userAnswer !== "" && $userAnswer == $correctAnswer) {
            $num_correct++;
        } else {
            $num_incorrect++;
        }
    } else {
        $correctAnswer = $_SESSION["seaAnswers"][$i];

        if ($userAnswer === $correctAnswer) {
            $num_correct++;
        } else {
            $num_incorrect++;
        }
    }
}

$current_points = ($num_correct * 3) - ($num_incorrect * 2);

if (!isset($_SESSION['overallScore'])) {
    $_SESSION['overallScore'] = 0;
}

$_SESSION['overallScore'] += $current_points;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Result</title>
</head>
<body>

    <h1>Result</h1>

    <p>Num of correct: <?php echo $num_correct; ?></p>

    <p>Num of incorrect: <?php echo $num_incorrect; ?></p>

    <p>Current point: <?php echo $current_points; ?></p>

    <p>Overall point: <?php echo $_SESSION['overallScore']; ?></p>

    <hr>
    <p><a href="quiz.php?category=math">Math Quiz</a><p>
    <p><a href="quiz.php?category=sea">Sea World Quiz</a><p>
    <p> <a href="leaderboard.php">Leaderboard</a><p>
    <p><a href="exit.php">Exit</a><p>

</body>
</html>