<?php
session_start();

if (!isset($_SESSION["nickname"])) {
    header("Location: index.php");
    exit;
}

$category = $_GET["category"];

if ($category == "math") {
    $fileName = "files/math.txt";
    $title = "Math Quiz";
} else {
    $fileName = "files/sea_world.txt";
    $title = "Sea World Quiz";
}

$allQuestions = file($fileName, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
shuffle($allQuestions);

$selectedQuestions = array_slice($allQuestions, 0, 3);
$_SESSION["selectedQuestions"] = $selectedQuestions;
$_SESSION["category"] = $category;
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1><?php echo $title; ?></h1>

    <form method="post" action="result.php">

        <?php
        for ($i = 0; $i < count($selectedQuestions); $i++) {
            $parts = explode("|", $selectedQuestions[$i]);

            echo "<div class='question-box'>";
            echo "<h3>Question " . ($i + 1) . "</h3>";

            if ($category == "math") {
                echo "<p>Solve: <strong>" . $parts[0] . "</strong></p>";
                echo "<input type='number' name='answer$i' autocomplete='off' required>";
            } else {
                $imageFile = trim($parts[0]);
                $correctName = trim($parts[1]);
                $wrongName = trim($parts[2]);
                $randomChoice = rand(0, 1);

                if ($randomChoice == 1) {
                    $displayName = $correctName;
                    $correctAnswer = "true";
                    } else {
                        $displayName = $wrongName;
                        $correctAnswer = "false";
                    }

            $_SESSION["seaAnswers"][$i] = $correctAnswer;

            echo "<img src='images/$imageFile' class='animal-img'>";
            echo "<p>Is this animal a <strong>$displayName</strong>?</p>";

            echo "<label><input type='radio' name='answer$i' value='true'> True</label>";
            echo "<label><input type='radio' name='answer$i' value='false'> False</label>";

            echo "</div>";
            }
        }
        ?>

        <button type="submit">Submit Quiz</button>
    </form>
</div>

</body>
</html>