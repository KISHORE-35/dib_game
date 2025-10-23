<?php
function updateStageScore($conn, $player_id, $stage, $score) {
    $check = $conn->prepare("SELECT * FROM stage_scores WHERE player_id=? AND stage_number=?");
    $check->bind_param("si", $player_id, $stage);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $update = $conn->prepare("UPDATE stage_scores SET answer_score=? WHERE player_id=? AND stage_number=?");
        $update->bind_param("isi", $score, $player_id, $stage);
        $update->execute();
    } else {
        $insert = $conn->prepare("INSERT INTO stage_scores (player_id, stage_number, answer_score) VALUES (?, ?, ?)");
        $insert->bind_param("ssi", $player_id, $stage, $score);
        $insert->execute();
    }
}

function updateTotalScore($conn, $player_id) {
    $stmt = $conn->prepare("SELECT SUM(answer_score + image_score) AS total FROM stage_scores WHERE player_id=?");
    $stmt->bind_param("s", $player_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $total = 0;
    if ($row = $result->fetch_assoc()) {
        $total = (int)$row['total'];
    }

    $update = $conn->prepare("UPDATE player SET total_score=? WHERE player_id=?");
    $update->bind_param("is", $total, $player_id);
    $update->execute();
}

function getTotalScore($conn, $player_id) {
    $stmt = $conn->prepare("SELECT total_score FROM player WHERE player_id=?");
    $stmt->bind_param("s", $player_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        return (int)$row['total_score'];
    }
    return 0;
}
?>
