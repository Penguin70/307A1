<?php
session_start();

function readTextLines($path)
{
    if (!file_exists($path)) {
        return [];
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    return array_map('trim', $lines);
}

function getQuestionFilePath($topic)
{
    $directory = __DIR__ . '/files';
    if ($topic === 'sea_world') {
        return $directory . '/sea_world.txt';
    }

    return $directory . '/math.txt';
}

function loadQuestions($topic)
{
    $lines = readTextLines(getQuestionFilePath($topic));
    $questions = [];

    foreach ($lines as $line) {
        if ($topic === 'sea_world') {
            $parts = explode('|', $line);
            if (count($parts) >= 3) {
                $correctName = trim($parts[1]);
                $wrongName = trim($parts[2]);
                $isTrue = (bool) mt_rand(0, 1);
                $statement = $isTrue ? 'The animal is a ' . $correctName . '.' : 'The animal is a ' . $wrongName . '.';

                $questions[] = [
                    'type' => 'sea_world',
                    'image' => trim($parts[0]),
                    'name' => $correctName,
                    'wrongName' => $wrongName,
                    'statement' => $statement,
                    'statement_is_true' => $isTrue
                ];
            }
        } else {
            $parts = explode('|', $line);
            if (count($parts) >= 2) {
                $questions[] = [
                    'type' => 'math',
                    'prompt' => trim($parts[0]),
                    'answer' => trim($parts[1])
                ];
            }
        }
    }

    return $questions;
}

function getRandomQuestions($topic, $count = 3)
{
    $questions = loadQuestions($topic);
    if (count($questions) < $count) {
        $count = count($questions);
    }

    shuffle($questions);
    return array_slice($questions, 0, $count);
}

function readLeaderboard()
{
    $path = __DIR__ . '/files/leaderboard.txt';
    if (!file_exists($path)) {
        return [];
    }

    $lines = readTextLines($path);
    $records = [];

    foreach ($lines as $line) {
        $parts = explode('|', $line, 2);
        if (count($parts) === 2) {
            $name = trim($parts[0]);
            $score = (int) trim($parts[1]);
            $records[$name] = $score;
        }
    }

    return $records;
}

function writeLeaderboard(array $records)
{
    $path = __DIR__ . '/files/leaderboard.txt';
    $content = '';
    ksort($records);

    foreach ($records as $nickname => $score) {
        $content .= $nickname . '|' . $score . PHP_EOL;
    }

    file_put_contents($path, $content);
}

function getLifetimePoints($nickname)
{
    $records = readLeaderboard();
    return isset($records[$nickname]) ? (int) $records[$nickname] : 0;
}

function updateLeaderboard($nickname, $pointsToAdd)
{
    $records = readLeaderboard();
    $nickname = trim($nickname);
    if ($nickname === '') {
        return;
    }

    $records[$nickname] = (isset($records[$nickname]) ? (int) $records[$nickname] : 0) + (int) $pointsToAdd;
    writeLeaderboard($records);
}

function startNewGame($nickname)
{
    $_SESSION['nickname'] = trim($nickname);
    $_SESSION['current_game_points'] = 0;
    unset($_SESSION['quiz_topic'], $_SESSION['quiz_questions'], $_SESSION['last_result']);
}

function ensurePlayer()
{
    if (empty($_SESSION['nickname'])) {
        header('Location: index.php');
        exit();
    }
}

function normalizeTopic($topic)
{
    return $topic === 'sea_world' ? 'sea_world' : 'math';
}

function prepareQuiz($topic)
{
    $topic = normalizeTopic($topic);
    $_SESSION['quiz_topic'] = $topic;
    $_SESSION['quiz_questions'] = getRandomQuestions($topic, 3);
    unset($_SESSION['last_result']);
}

function processQuizAnswers(array $postData)
{
    $topic = normalizeTopic($_SESSION['quiz_topic'] ?? 'math');
    $questions = $_SESSION['quiz_questions'] ?? [];
    $correct = 0;
    $incorrect = 0;

    foreach ($questions as $index => $question) {
        $answer = $postData['answer'][$index] ?? '';

        if ($topic === 'math') {
            $isCorrect = trim($answer) !== '' && strtolower(trim((string) $answer)) === strtolower(trim((string) $question['answer']));
        } else {
            $isCorrect = trim($answer) !== '' && strtolower(trim((string) $answer)) === ($question['statement_is_true'] ? 'true' : 'false');
        }

        if ($isCorrect) {
            $correct++;
        } else {
            $incorrect++;
        }
    }

    $points = ($correct * 3) - ($incorrect * 2);
    $previous_total = (int) ($_SESSION['current_game_points'] ?? 0);
    $_SESSION['current_game_points'] = $previous_total + $points;
    $_SESSION['last_result'] = [
        'topic' => $topic,
        'correct' => $correct,
        'incorrect' => $incorrect,
        'quiz_points' => $points,
        'overall_points' => $previous_total
    ];

    return $_SESSION['last_result'];
}

function getCurrentGamePoints()
{
    return (int) ($_SESSION['current_game_points'] ?? 0);
}

if (!defined('QUIZ_CORE_ONLY') || !QUIZ_CORE_ONLY) {
    ensurePlayer();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $result = processQuizAnswers($_POST);
        updateLeaderboard($_SESSION['nickname'], $result['quiz_points']);
        header('Location: result.php');
        exit();
    }

    $topic = normalizeTopic($_GET['topic'] ?? ($_SESSION['quiz_topic'] ?? 'math'));
    prepareQuiz($topic);
    $questions = $_SESSION['quiz_questions'] ?? [];
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Quiz</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="container">
            <h1>Current Game</h1>
            <p>Player: <strong><?= htmlspecialchars($_SESSION['nickname']) ?></strong></p>
            <p>Overall points in this game: <strong><?= getCurrentGamePoints() ?></strong></p>
            <h2><?= $topic === 'sea_world' ? 'Sea World Quiz' : 'Math Quiz' ?></h2>
            <form method="post">
                <?php foreach ($questions as $index => $question): ?>
                    <div class="question-card">
                        <?php if ($topic === 'sea_world'): ?>
                            <?php $imagePath = strpos($question['image'], 'images/') === 0 ? $question['image'] : 'images/' . $question['image']; ?>
                            <img src="<?= htmlspecialchars($imagePath) ?>" alt="Sea animal" class="quiz-image">
                            <p><strong><?= htmlspecialchars($question['statement']) ?></strong></p>
                            <p>True or False?</p>
                            <label><input type="radio" name="answer[<?= $index ?>]" value="true"> True</label>
                            <label><input type="radio" name="answer[<?= $index ?>]" value="false"> False</label>
                        <?php else: ?>
                            <p><?= htmlspecialchars($question['prompt']) ?></p>
                            <input type="number" name="answer[<?= $index ?>]" placeholder="Enter result" step="any">
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                <button type="submit">Finish Quiz</button>
            </form>
            <p class="links">
                <a href="leaderboard.php">Leaderboard</a>
                <a href="exit.php">Exit</a>
            </p>
        </div>
    </body>
    </html>
    <?php
}
