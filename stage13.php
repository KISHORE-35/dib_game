<?php
session_start();
include 'db.php';
include 'functions.php'; // Contains updateStageScore() and updateTotalScore()

if (!isset($_SESSION['player_id'])) {
    header("Location: index.php");
    exit();
}

$player_id = $_SESSION['player_id'];
$team_name = $_SESSION['team_name'] ?? '';
$stage_number = 13; // Stage 13 (final stage)

$wrong_answer = false;

// Handle form submission
if (isset($_POST['submit'])) {
    $answer = strtolower(trim($_POST['answer']));
    $correct_answer = "bottle"; // ✅ Replace with actual Stage 13 correct answer

    if ($answer === $correct_answer) {
        updateStageScore($conn, $player_id, $stage_number, 100);
        updateTotalScore($conn, $player_id);
        header("Location: stage13image.php"); // Redirect to Stage 13 image upload page
        exit();
    } else {
        $wrong_answer = true;
    }
}

// Handle skip
if (isset($_GET['skip']) && $_GET['skip'] === 'true') {
    updateStageScore($conn, $player_id, $stage_number, 0);
    updateTotalScore($conn, $player_id);
    header("Location: final.php"); // ✅ Redirect to final page after skipping
    exit();
}

// Fetch total score (sum of all completed stages)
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
<title>DIB Secret Service - Stage 13</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body, html { height:100%; background:#1C1B1B; color:#D4A35D; font-family:'Poppins', sans-serif; overflow:hidden; }
.stage-bg { display:flex; flex-direction:column; align-items:center; justify-content:space-between; height:100vh; padding:20px 0; }
.logo { width:160px; max-width:60%; margin-top:10px; }
.stage-content { flex-grow:1; display:flex; flex-direction:column; justify-content:center; align-items:center; width:100%; }
.stage-content img { width:90%; max-width:400px; border-radius:10px; transition:transform 0.3s; }
.stage-content img:hover { transform:scale(1.02); }
.answer-form { margin-top:40px; display:flex; justify-content:center; }
.answer-form input { width:200px; padding:10px 15px; border-radius:25px 0 0 25px; border:none; outline:none; font-size:16px; }
.answer-form button { background:#D4A35D; border:none; padding:10px 20px; border-radius:0 25px 25px 0; color:#000; font-weight:bold; cursor:pointer; transition:0.3s; }
.answer-form button:hover { background:#ffca6b; }
.bottom-buttons { width:90%; display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; }
.bottom-buttons button { background:#D4A35D; border:none; padding:12px 28px; border-radius:25px; color:#000; font-weight:bold; cursor:pointer; font-size:16px; transition:0.3s; }
.bottom-buttons button:hover { background:#ffca6b; }
@media (max-width:480px) {
    .logo { width:140px; }
    .stage-content img { width:95%; }
    .bottom-buttons button { font-size:14px; padding:10px 24px; }
    .answer-form input { width:160px; }
}
@media (min-width:768px){
    .stage-content img { max-width:500px; }
}
</style>
<script>
function skipStage() {
    if (confirm("Are you sure you want to skip this stage?")) {
        window.location.href = "?skip=true";
    }
}
</script>
</head>
<body>

<div class="stage-bg">
    <img src="assets/DIBSecretServiceLogo.png" alt="DIB Logo" class="logo">

    <div class="stage-content">
        <img src="assets/clue13.png" alt="Stage 13 Clue">
        <form class="answer-form" method="post">
            <input type="text" name="answer" placeholder="Enter Answer" required>
            <button type="submit" name="submit">Submit</button>
        </form>
        <?php if ($wrong_answer): ?>
            <p style="color:red;margin-top:10px;">❌ Wrong answer! Try again.</p>
        <?php endif; ?>
    </div>

    <div class="bottom-buttons">
        <button>Score: <?php echo $total_score; ?></button>
        <button type="button" onclick="skipStage()">Skip</button>
    </div>
</div>

</body>
</html>
