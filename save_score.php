<?php
// save_score.php
require 'config.php';
header('Content-Type: application/json');
if (!isset($_SESSION['teacher_id'])) {
    echo json_encode(['success'=>false,'error'=>'Not authenticated']);
    exit;
}

$student_id = intval($_POST['student_id'] ?? 0);
if (!$student_id) {
    echo json_encode(['success'=>false,'error'=>'student_id required']);
    exit;
}

// collect inputs and nullify empty
$fields = ['sumatif_a','sumatif_b','sumatif_c','sumatif_d','sumatif_e','asts','asas','avg_sumatif','avg_asts_asas','raport_score'];
$data = [];
foreach ($fields as $f) {
    $v = $_POST[$f] ?? null;
    if ($v === '' || $v === null) $data[$f] = null;
    else $data[$f] = is_numeric($v) ? (float)$v : null;
}

// upsert into scores
try {
    $stmt = $pdo->prepare("SELECT id FROM scores WHERE student_id = ?");
    $stmt->execute([$student_id]);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        $sql = "UPDATE scores SET sumatif_a = :sumatif_a, sumatif_b = :sumatif_b, sumatif_c = :sumatif_c, sumatif_d = :sumatif_d, sumatif_e = :sumatif_e,
                asts = :asts, asas = :asas, avg_sumatif = :avg_sumatif, avg_asts_asas = :avg_asts_asas, raport_score = :raport_score WHERE student_id = :student_id";
        $stmt = $pdo->prepare($sql);
    } else {
        $sql = "INSERT INTO scores (student_id, sumatif_a, sumatif_b, sumatif_c, sumatif_d, sumatif_e, asts, asas, avg_sumatif, avg_asts_asas, raport_score)
                VALUES (:student_id, :sumatif_a, :sumatif_b, :sumatif_c, :sumatif_d, :sumatif_e, :asts, :asas, :avg_sumatif, :avg_asts_asas, :raport_score)";
        $stmt = $pdo->prepare($sql);
    }

    $params = [
        ':student_id' => $student_id,
        ':sumatif_a' => $data['sumatif_a'],
        ':sumatif_b' => $data['sumatif_b'],
        ':sumatif_c' => $data['sumatif_c'],
        ':sumatif_d' => $data['sumatif_d'],
        ':sumatif_e' => $data['sumatif_e'],
        ':asts' => $data['asts'],
        ':asas' => $data['asas'],
        ':avg_sumatif' => $data['avg_sumatif'],
        ':avg_asts_asas' => $data['avg_asts_asas'],
        ':raport_score' => $data['raport_score']
    ];
    $stmt->execute($params);
    echo json_encode(['success'=>true]);
} catch (Exception $e) {
    echo json_encode(['success'=>false,'error'=>$e->getMessage()]);
}
