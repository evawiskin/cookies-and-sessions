<?php

$seconds_in_one_day = 60 * 60 * 24;

// Clear cookies
if (isset($_GET["clear"])) {
    setcookie("guess-target", "",   time() - 100);
    setcookie("user-name", "",      time() - 100);

    header("Location: cookies.php");
    exit;
}

// Save username
if (isset($_POST["user-name"]) && !empty(trim($_POST["user-name"]))) {

    setcookie(
        "user-name",
        trim($_POST["user-name"]),
        time() + $seconds_in_one_day
    );

    // Create random target number
    setcookie(
        "guess-target",
        random_int(1, 100),
        time() + $seconds_in_one_day
    );

    header("Location: cookies.php");
    exit;
}

$message = "";

// Processes a guess
if (
    isset($_POST["user-guess"]) &&
    isset($_COOKIE["guess-target"])
) {

    $guess = (int)$_POST["user-guess"];
    $target = (int)$_COOKIE["guess-target"];
    if ($guess == $target) {
        $message = "Correct! A new number has been generated.";
        setcookie(
            "guess-target",
            random_int(1, 100),
            time() + $seconds_in_one_day
        );
    }
    elseif ($guess < $target) {
        $message = "Too low! Try again.";
    }
    else {
        $message = "Too high! Try again.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="/cookie.png">
    <title>Cookie Guessing Game</title>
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
            padding: 20px 90px;
            border: none;
            background-color: #9D653A;
            color: white;
            cursor: pointer;
            border-radius: 4px;
        }

        input[type="submit"]:hover {
            background-color: #C2864C;
            padding: 20px 90px;
        }

        .message {margin-top: 15px;
            font-weight: bold;
            font-size: 18px;
        }

        .clear-link {
            display: inline-block;
            margin-top: 20px;
            color: #9D653A;
            font-weight: bold;
            text-decoration: none;
        }

        .clear-link:hover {color: #C2864C;
            text-decoration: underline;
        }

        .cookie-img {padding: 20px; }

    </style>

</head>
<body>

<?php if (!isset($_COOKIE["user-name"])) : ?>
    <h1>Number Guessing Game</h1>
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
    <img src="cookie.png" width: 100px height: 50px alt="a chocolate chip cookie">
    </div>

<?php else : ?>

    <h1>
        Welcome,
        <?php echo htmlspecialchars($_COOKIE["user-name"]); ?>! <!---gets the user's name--->
    </h1>
    <p>I'm thinking of a number between 1 and 100.</p>
    <form method="post"> <!---gets sent in request body rather than the url--->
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
            <?php echo $message; ?>
        </div>

    <?php endif; ?>

    <a class="clear-link" href="cookies.php?clear=1"> <!---Restarts the game--->
        Clear Cookies / Restart Game
    </a>

<?php endif; ?>

</div>
</body>
</html>