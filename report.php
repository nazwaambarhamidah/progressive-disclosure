<?php
// report.php
require 'config.php';
if (!isset($_SESSION['teacher_id'])) header('Location: login.php');
$student_id = intval($_GET['student_id'] ?? 0);

$stmt = $pdo->prepare("SELECT s.*, c.name as class_name FROM students s JOIN classes c ON s.class_id=c.id WHERE s.id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$student) die("Siswa tidak ditemukan.");

$stmt = $pdo->prepare("SELECT * FROM scores WHERE student_id = ?");
$stmt->execute([$student_id]);
$scores = $stmt->fetch(PDO::FETCH_ASSOC);

// same description mapping as score.php
$sumatif_descriptions = [
    'sumatif_a' => 'memahami konsep bangun ruang',
    'sumatif_b' => 'menerapkan rumus keliling dan luas',
    'sumatif_c' => 'menginterpretasikan data statistika sederhana',
    'sumatif_d' => 'menganalisis hubungan sebab akibat',
    'sumatif_e' => 'menerapkan konsep persamaan linear'
];

function get_desc_for_score($label, $score) {
    global $sumatif_descriptions;
    $topic = $sumatif_descriptions[$label] ?? 'capaian pembelajaran';
    if ($score >= 88) return "memiliki kemampuan sangat baik dalam {$topic}";
    if ($score >= 75) return "baik dalam {$topic}";
    if ($score >= 38) return "cukup dalam {$topic}";
    return "perlu bimbingan dalam {$topic}";
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Report - <?=htmlspecialchars($student['name'])?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  
<nav class="navbar navbar-dark bg-primary shadow-sm py-3">
  <div class="container">
    <!-- <a href="students.php?class_id=<?=$student['class_id']?>" class="navbar-brand">← Kembali ke Siswa</a> -->
    <a href="students.php?class_id=<?=$student['class_id']?>" class="navbar-brand">← Kembali ke Siswa</a>
    <div>
      <span class="me-3 text-white">Hai, <?=htmlspecialchars($_SESSION['teacher_name'])?></span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>
<div class="container py-4">
  <h5>Informasi Nilai: <?=htmlspecialchars($student['name'])?> (<?=$student['class_name']?>)</h5>
  <?php if (!$scores): ?>
    <div class="alert alert-warning">Belum ada nilai yang disimpan untuk siswa ini.</div>
  <?php else: ?>
    <table class="table table-bordered bg-white">
      <thead><tr>
        <th>Komponen</th><th>Nilai</th><th>Deskripsi</th>
      </tr></thead>
      <tbody>
        <?php foreach (['sumatif_a','sumatif_b','sumatif_c','sumatif_d','sumatif_e'] as $k): 
          $val = $scores[$k];
        ?>
        <tr>
          <td><?=strtoupper(str_replace('_', ' ', $k))?>: <?=htmlspecialchars($sumatif_descriptions[$k])?></td>
          <td><?= $val === null ? '-' : intval($val) ?></td>
          <td><?= $val === null ? '-' : htmlspecialchars(get_desc_for_score($k, intval($val))) ?></td>
        </tr>
        <?php endforeach; ?>
        <tr>
          <td>ASTS</td><td><?= $scores['asts'] ?? '-' ?></td><td>-</td>
        </tr>
        <tr>
          <td>ASAS</td><td><?= $scores['asas'] ?? '-' ?></td><td>-</td>
        </tr>
        <tr>
          <td>S (Rata-Rata Sumatif)</td><td><?= $scores['avg_sumatif'] ?? '-' ?></td><td>-</td>
        </tr>
        <tr>
          <td>AS (Rata-Rata ASTS & ASAS)</td><td><?= $scores['avg_asts_asas'] ?? '-' ?></td><td>-</td>
        </tr>
        <tr>
          <td>Nilai Raport (60% S + 40% AS)</td><td><?= $scores['raport_score'] ?? '-' ?></td><td>-</td>
        </tr>
      </tbody>
    </table>
    <a href="score.php?student_id=<?=$student_id?>" class="btn btn-primary">Edit Nilai</a>
  <?php endif; ?>
</div>
</body>
</html>
