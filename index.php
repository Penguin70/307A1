<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nickname = trim($_POST["nickname"]);

    if ($nickname == "") {
        $error = "Please enter your nickname.";
    } else {
        $_SESSION["nickname"] = $nickname;
        $_SESSION["overallScore"] = 0;

        if (isset($_POST["go_math"])) {
            header("Location: quiz.php?category=math");
            exit;
        }

        if (isset($_POST["go_sea"])) {
            header("Location: quiz.php?category=sea");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Learning Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Learning Hub</h1>
    <p>Enter your nickname and choose a quiz.</p>

    <form method="post" action="index.php" class="card">
        <label>Nickname:</label>
        <input type="text" name="nickname">

        <p class="error"><?php echo $error; ?></p>

        <button type="submit" name="go_math">Math Quiz</button>
        <button type="submit" name="go_sea">Sea World Quiz</button>
    </form>
</div>

</body>
</html>