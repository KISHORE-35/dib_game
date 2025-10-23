<?php
session_start();
if (!isset($_SESSION['player_id'])) {
    header("Location: index.php");
    exit();
}

$player_id = $_SESSION['player_id'];
$team_name = $_SESSION['team_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DIB Secret Service - Instruction</title>

<!-- Font -->
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body, html {
        height: 100%;
        font-family: 'Poppins', sans-serif;
        background-color: #1c1b1b;
        overflow: hidden;
    }

    /* Background */
    .instruction-bg {
        position: relative;
        height: 100vh;
        width: 100%;
        background: url('assets/instruction_bg.png') no-repeat center center/cover;
        color: #D4A35D;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        text-align: center;
        padding: 20px;
    }

    /* Logo */
    .logo {
        width: 200px;
        max-width: 60%;
        margin-top: 25px;
    }

    /* Instruction section centered */
    .instruction-content {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        width: 100%;
        text-align: center;
        padding: 0 20px;
    }

    .instruction-content h2 {
        font-family: 'Bebas Neue', cursive;
        font-size: 36px;
        color: #D4A35D;
        margin-top: -80px;
        margin-bottom: 20px;
        letter-spacing: 1px;
        border-bottom: 2px solid #D4A35D;
        display: inline-block;
        padding-bottom: 5px;
    }

    .instruction-content ul {
        list-style-type: disc;
        color: #D4A35D;
        font-size: 17px;
        max-width: 360px;
        line-height: 1.7;
        text-align: left;
        padding-left: 25px;
    }

    .instruction-content li {
        margin-bottom: 10px;
    }

    /* Fixed bottom buttons */
    .bottom-buttons {
        position: fixed;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        width: 90%;
        display: flex;
        justify-content: space-between;
    }

    .bottom-buttons button {
        background: #D4A35D;
        border: none;
        padding: 12px 28px;
        border-radius: 25px;
        color: #000;
        font-weight: bold;
        cursor: pointer;
        font-size: 16px;
        transition: 0.3s;
    }

    .bottom-buttons button:hover {
        background: #ffca6b;
    }

    /* Mobile view adjustments */
    @media (max-width: 480px) {
        .logo {
            width: 180px;
            margin-top: 20px;
        }

        .instruction-content h2 {
            font-size: 28px;
        }

        .instruction-content ul {
            font-size: 15px;
            padding: 0 15px 0 25px;
            max-width: 90%;
        }

        .bottom-buttons button {
            font-size: 14px;
            padding: 8px 20px;
        }
    }
</style>
</head>
<body>

<div class="instruction-bg">
    <!-- Logo -->
    <img src="assets/DIBSecretServiceLogo.png" alt="DIB Logo" class="logo">

    <!-- Instructions Center -->
    <div class="instruction-content">
        <h2>INSTRUCTION</h2>
        <ul>
            <li>The objective of the game is to score the most points by solving the most number of clues.</li>
            <li>Every correct answer will give you <strong>+100 points</strong>.</li>
            <li>If you don't upload a photo you will get <strong>-50 points</strong>.</li>
        </ul>
    </div>

    <!-- Bottom Buttons -->
    <div class="bottom-buttons">
        <button>Score: 0</button>
        <form action="1.php" method="get">
            <button type="submit">Next</button>
        </form>
    </div>
</div>

</body>
</html>
