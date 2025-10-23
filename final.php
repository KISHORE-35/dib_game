<?php
session_start();
include 'db.php';
include 'functions.php';

if (!isset($_SESSION['player_id'])) {
    header("Location: index.php");
    exit();
}

$player_id = $_SESSION['player_id'];

// Fetch total score
$stmt = $conn->prepare("
    SELECT COALESCE(SUM(answer_score + image_score), 0) AS total_score
    FROM stage_scores
    WHERE player_id = ?
");
$stmt->bind_param("s", $player_id);
$stmt->execute();
$result = $stmt->get_result();
$total_score = 0;
if ($row = $result->fetch_assoc()) {
    $total_score = (int)$row['total_score'];
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DIB Secret Service - Mission Complete</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body, html { height:100%; background:#1C1B1B; color:#D4A35D; font-family:'Poppins', sans-serif; display:flex; justify-content:center; align-items:center; }
.container { text-align:center; padding:20px; }
.logo { width:160px; max-width:60%; margin-bottom:20px; }
h1 { font-family:'Bebas Neue', cursive; font-size:48px; margin-bottom:20px; }
h2 { font-size:28px; margin-bottom:15px; }
p { font-size:18px; margin-bottom:15px; }
.button { background:#D4A35D; border:none; padding:12px 28px; border-radius:25px; color:#000; font-weight:bold; font-size:16px; cursor:pointer; transition:0.3s; text-decoration:none; }
.button:hover { background:#ffca6b; }
@media(max-width:480px){.logo{width:140px;} h1{font-size:36px;} h2{font-size:24px;} p{font-size:16px;} .button{font-size:14px;padding:10px 24px;}}
</style>
</head>
<body>

<div class="container">
    <img src="assets/DIBSecretServiceLogo.png" alt="DIB Logo" class="logo">
    <h1>🎉 Mission Complete!</h1>
    <h2>Agent ID: <?php echo htmlspecialchars($player_id); ?></h2>
    <p>Your total score: <strong><?php echo $total_score; ?></strong></p>
    <p>Thank you for playing the DIB Secret Service game.</p>
    <a class="button" href="index.php">Return to Home</a>
</div>

</body>
</html>
