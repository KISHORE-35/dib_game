<?php
session_start();
include 'db.php'; // your DB connection
include 'functions.php'; // Contains updateTotalScore()

if (!isset($_SESSION['player_id'])) {
    header("Location: index.php");
    exit();
}

$player_id = $_SESSION['player_id'];
$stage_number = 13; // Stage 13 (final stage)

// Handle image upload
$upload_msg = "";
if(isset($_POST['upload_image']) && isset($_FILES['stage_image'])) {
    $file = $_FILES['stage_image'];
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
    if(in_array($file['type'], $allowed_types) && $file['size'] <= 5*1024*1024) {
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $new_name = "stage".$stage_number."_".$player_id.".".$ext;
        $upload_dir = "uploads/";
        if(!is_dir($upload_dir)) { mkdir($upload_dir, 0755, true); }
        move_uploaded_file($file['tmp_name'], $upload_dir.$new_name);

        // Update DB with actual file name
        $stmt2 = $conn->prepare("UPDATE stage_scores SET uploaded_image = ? WHERE player_id = ? AND stage_number = ?");
        $stmt2->bind_param("ssi", $new_name, $player_id, $stage_number);
        $stmt2->execute();

        // Update total score
        updateTotalScore($conn, $player_id);

        $upload_msg = "✅ Image uploaded successfully!";
    } else {
        $upload_msg = "❌ Invalid file type or size too large.";
    }
}

// Fetch total score (all completed stages)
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
<title>DIB Secret Service - Stage 13 Answer</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;}
body, html{height:100%;background-color:#1C1B1B;color:#D4A35D;font-family:'Poppins', sans-serif;overflow:hidden;}
.container{display:flex;flex-direction:column;align-items:center;justify-content:space-between;height:100vh;padding:20px 0;}
.logo{width:160px;margin-top:10px;}
.center-content{flex-grow:1;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;}
.center-content img{width:90%;max-width:400px;height:auto;margin-bottom:20px;}
.answer-text{font-size:28px;font-weight:bold;margin-bottom:10px;}
.answer-object{font-size:24px;margin-bottom:15px;}
.note{font-size:14px;color:#e8c886;margin-bottom:25px;}
.upload-form input[type="file"]{padding:5px;}
.upload-form button{background:#D4A35D;border:none;padding:10px 20px;border-radius:25px;color:#000;font-weight:bold;cursor:pointer;margin-left:10px;}
.upload-form button:hover{background:#ffca6b;}
.bottom-buttons{width:90%;display:flex;justify-content:space-between;margin-bottom:20px;}
.bottom-buttons button{background:#D4A35D;border:none;padding:12px 28px;border-radius:25px;color:#000;font-weight:bold;font-size:16px;cursor:pointer;transition:0.3s;}
.bottom-buttons button:hover{background:#ffca6b;}
@media(max-width:480px){.logo{width:140px;}.center-content img{width:95%;max-width:360px;}.bottom-buttons button{font-size:14px;padding:10px 24px;} }
</style>
</head>
<body>

<div class="container">
    <img src="assets/DIBSecretServiceLogo.png" alt="DIB Logo" class="logo">

    <div class="center-content">
        <div class="answer-text">ANSWER</div>
        <div class="answer-object">Bottle</div> <!-- Stage 13 answer -->
        <div class="note">
            Congratulations, Agent!<br>
            This is the final object. Capture a picture with it.<br>
            (Your face must be clearly visible!)
        </div>

        <!-- Upload Image Form -->
        <form class="upload-form" method="post" enctype="multipart/form-data">
            <input type="file" name="stage_image" required>
            <button type="submit" name="upload_image">Upload Image</button>
        </form>
        <?php if($upload_msg) echo "<p style='margin-top:10px;'>$upload_msg</p>"; ?>
    </div>

    <div class="bottom-buttons">
        <button>Score: <?php echo $total_score; ?></button>
        <button onclick="window.location.href='final.php'">Finish</button> <!-- Final stage next -->
    </div>
</div>

</body>
</html>
