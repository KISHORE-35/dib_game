<?php
session_start();

// Database connection
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $player_id = $_POST['player_id'];

    $sql = "SELECT * FROM player WHERE player_id = '$player_id' LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // ✅ Correct player_id
        $_SESSION['player_id'] = $player_id;
        header("Location: instruction.php");
        exit();
    } else {
        // ❌ Invalid ID
        echo "<script>alert('Invalid Player ID!'); window.location='index.php';</script>";
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DIB Secret Service Login</title>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body, html {
        height: 100%;
        font-family: 'Poppins', sans-serif;
        background-color: #000;
    }

    /* Full-screen background image */
    .background {
        position: relative;
        height: 100vh;
        width: 100%;
        background: url('assets/dibmain_background.png') no-repeat center center/cover; /* your faceless man image */
        display: flex;
        justify-content: center;
        align-items: flex-end;
    }

    /* Glass-style login box at the bottom */
    .login-box {
        width: 90%;
        max-width: 350px;
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(8px);
        border-radius: 16px;
        box-shadow: 0 0 10px rgba(255, 255, 255, 0.15);
        padding: 20px;
        margin-bottom: 60px;
        text-align: center;
    }

    .login-box input {
        width: 100%;
        background: transparent;
        border: none;
        border-bottom: 2px solid #ffb300;
        padding: 12px 8px;
        color: white;
        font-size: 16px;
        outline: none;
        margin-bottom: 20px;
    }

    .login-box button {
        width: 100%;
        background: #ffb300;
        border: none;
        padding: 12px;
        border-radius: 8px;
        color: #000;
        font-weight: bold;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }

    .login-box button:hover {
        background: #ff9d00;
    }

    ::placeholder {
        color: #ccc;
        opacity: 0.8;
    }

    /* Mobile responsiveness */
    @media (max-width: 480px) {
        .login-box {
            width: 85%;
            margin-bottom: 40px;
            padding: 15px;
        }

        .login-box input,
        .login-box button {
            font-size: 15px;
        }
    }
</style>
</head>
<body>

<div class="background">
    <form method="POST" class="login-box">
        <input type="text" id="player_id" name="player_id" placeholder="Enter Player ID" required>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
