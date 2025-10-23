<?php
session_start();
include 'db.php'; // Database connection

if (!isset($_SESSION['player_id'])) {
    header("Location: index.php");
    exit();
}

$player_id = $_SESSION['player_id'];
$team_name = $_SESSION['team_name'] ?? '';

// Fetch total score (sum of all completed stages so far)
$total_score = 0;
$stmt = $conn->prepare("
    SELECT COALESCE(SUM(answer_score + image_score), 0) AS total_score
    FROM stage_scores
    WHERE player_id = ?
");
$stmt->bind_param("s", $player_id);
$stmt->execute();
$result = $stmt->get_result();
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
<title>DIB Secret Service - Stage 1</title>

<!-- Font -->
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">

<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body, html { height: 100%; background-color: #1C1B1B; color: #D4A35D; font-family: 'Poppins', sans-serif; overflow: hidden; }
.stage-bg { position: relative; height: 100vh; width: 100%; display: flex; flex-direction: column; align-items: center; justify-content: space-between; padding: 20px 0; }
.logo { width: 160px; max-width: 60%; margin-top: 10px; }
.stage-content { flex-grow: 1; display: flex; justify-content: center; align-items: center; width: 100%; }
.stage-content img { width: 90%; max-width: 400px; height: auto; object-fit: contain; border-radius: 10px; transition: transform 0.3s ease; }
.stage-content img:hover { transform: scale(1.02); }
.bottom-buttons { width: 90%; display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
.bottom-buttons button { background: #D4A35D; border: none; padding: 12px 28px; border-radius: 25px; color: #000; font-weight: bold; cursor: pointer; font-size: 16px; transition: 0.3s; }
.bottom-buttons button:hover { background: #ffca6b; }
@media (max-width: 480px) { .logo { width: 140px; } .stage-content img { width: 95%; max-width: 360px; } .bottom-buttons button { font-size: 14px; padding: 10px 24px; } }
@media (min-width: 768px) { .stage-content img { max-width: 500px; } }
</style>
</head>
<body>

<div class="stage-bg">
    <!-- Logo -->
    <img src="assets/DIBSecretServiceLogo.png" alt="DIB Logo" class="logo">

    <!-- Center image -->
    <div class="stage-content">
        <img src="assets/1.png" alt="Stage 1 Image">
    </div>

    <!-- Bottom Buttons -->
    <div class="bottom-buttons">
        <!-- Show 0 initially or total score if returning -->
        <button>Score: <?php echo $total_score; ?></button>

        <form action="stage1.php" method="get">
            <button type="submit">Next</button>
        </form>
    </div>
</div>

</body>
</html>
