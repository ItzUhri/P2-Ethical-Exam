<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Hijacked!</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: black;
            color: #00ff00;
            font-family: "Courier New", monospace;
            text-align: center;
            padding-top: 100px;
        }

        .hijack-box {
            border: 2px solid #00ff00;
            display: inline-block;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px #00ff00;
        }

        h1 {
            font-size: 32px;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        p {
            font-size: 18px;
        }

        .glitch {
            color: #00ff00;
            font-size: 36px;
            animation: glitch 1s infinite;
        }

        @keyframes glitch {
            0% {
                text-shadow: 2px 2px red;
            }

            25% {
                text-shadow: -2px -2px blue;
            }

            50% {
                text-shadow: 2px -2px lime;
            }

            75% {
                text-shadow: -2px 2px yellow;
            }

            100% {
                text-shadow: 2px 2px red;
            }
        }

        button {
            margin-top: 20px;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            background: red;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: darkred;
        }
    </style>
</head>

<body>
    <div class="hijack-box">
        <h1 class="glitch">⚠ Congratulations ⚠</h1>
        <p>You have officially been <strong>HIJACKED</strong> 😈</p>
        <p>But don’t worry, <?php echo htmlspecialchars($_SESSION['username']); ?>... this is just for fun! 😉</p>
        <a href="logout.php"><button>Escape (Logout)</button></a>
    </div>
</body>

</html>