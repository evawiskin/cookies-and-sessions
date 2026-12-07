<?php
session_start();

$message = "";

// Restart the game
if (isset($_GET["clear"])) {

    session_unset();
    session_destroy();

    header("Location: cookies-sessions.php");
    exit;
}

// Start a new game
if (
    isset($_POST["user-name"]) &&
    !empty(trim($_POST["user-name"]))
) {

    $_SESSION["user-name"] = trim($_POST["user-name"]);

    // Secret number stored on server
    $_SESSION["guess-target"] = random_int(1, 100);

    header("Location: cookies-sessions.php");
    exit;
}

// Process guesses
if (
    isset($_POST["user-guess"]) &&
    isset($_SESSION["guess-target"])
) {

    $guess = (int) $_POST["user-guess"];
    $target = $_SESSION["guess-target"];

    if ($guess === $target) {

        $message = "Correct! I've now thinking of a new number.";

        // Generate another secret number
        $_SESSION["guess-target"] = random_int(1, 100);

    } elseif ($guess < $target) {

        $message = "Too low! Try again.";

    } else {

        $message = "Too high! Try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sessions: Guessing Game</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
            padding-top: 50px;
        }

        h1 {color: #333; }

        input[type="text"],
        input[type="number"] {
            padding: 10px;
            width: 220px;
            margin: 10px;
        }

        input[type="submit"] {
            padding: 15px 40px;
            border: none;
            background-color: #9D653A;
            color: white;
            border-radius: 4px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #C2864C;
        }

        .message {
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
        }

        .restart {
            display: inline-block;
            margin-top: 20px;
            color: #9D653A;
            text-decoration: none;
            font-weight: bold;
        }

        .restart:hover {
            color: #C2864C;
            text-decoration: underline;
        }

        .cookie-img {margin-top: 20px; }

    </style>
</head>
<body>

<?php if (!isset($_SESSION["user-name"])) : ?>

    <h1>Sessions: Guessing Game</h1>

    <p>Please enter your name to start the game.</p>

    <form method="post">

        <input
            type="text"
            name="user-name"
            placeholder="Enter your name"
            required>

        <br>

        <input
            type="submit"
            value="Start Game">

    </form>

    <div class="cookie-img">
        <img
            src="cookie.png"
            width="600"
            height="600"
            alt="Chocolate chip cookie">
    </div>

<?php else : ?>

    <h1>
        Welcome,
        <?php echo htmlspecialchars($_SESSION["user-name"]); ?>!
    </h1>

    <p>I'm thinking of a number between 1 and 100.</p>

    <form method="post">

        <input
            type="number"
            name="user-guess"
            placeholder="Enter your guess"
            min="1"
            max="100"
            required>

        <br>

        <input
            type="submit"
            value="Submit Guess">

    </form>

    <?php if (!empty($message)) : ?>

        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php endif; ?>

    <a class="restart" href="cookies-sessions.php?clear=1">
        Restart Game
    </a>

<?php endif; ?>

</body>
</html>