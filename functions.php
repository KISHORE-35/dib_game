<?php
/**
 * Update or insert the score for a particular stage
 *
 * @param mysqli $conn
 * @param string $player_id
 * @param int $stage
 * @param int $score
 */
function updateStageScore($conn, $player_id, $stage, $score) {
    $check = $conn->prepare("SELECT * FROM stage_scores WHERE player_id=? AND stage_number=?");
    $check->bind_param("si", $player_id, $stage);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        // Update existing stage score
        $update = $conn->prepare("UPDATE stage_scores SET answer_score=? WHERE player_id=? AND stage_number=?");
        $update->bind_param("isi", $score, $player_id, $stage);
        $update->execute();
    } else {
        // Insert new stage score
        $insert = $conn->prepare("INSERT INTO stage_scores (player_id, stage_number, answer_score) VALUES (?, ?, ?)");
        $insert->bind_param("ssi", $player_id, $stage, $score);
        $insert->execute();
    }
}

/**
 * Calculate total score and update player table
 * Also updates current_stage to the latest completed stage
 *
 * @param mysqli $conn
 * @param string $player_id
 */
function updateTotalScore($conn, $player_id) {
    // Get total score and latest stage completed
    $stmt = $conn->prepare("
        SELECT 
            COALESCE(SUM(answer_score + image_score),0) AS total, 
            COALESCE(MAX(stage_number),1) AS max_stage 
        FROM stage_scores 
        WHERE player_id=?
    ");
    $stmt->bind_param("s", $player_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $total = 0;
    $max_stage = 1;
    if ($row = $result->fetch_assoc()) {
        $total = (int)$row['total'];
        $max_stage = (int)$row['max_stage'];
    }

    // Update total_score and current_stage in player table
    $update = $conn->prepare("UPDATE player SET total_score=?, current_stage=? WHERE player_id=?");
    $update->bind_param("iis", $total, $max_stage, $player_id);
    $update->execute();
}

/**
 * Fetch total score for a player
 *
 * @param mysqli $conn
 * @param string $player_id
 * @return int
 */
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
