<?php
// seed.php - run once to populate DB with sample teacher, classes, students
require 'config.php'; // expects $pdo in config

// create sample teacher (username: guru1, password: password123)
$pw = password_hash('password123', PASSWORD_DEFAULT);
$pdo->prepare("INSERT INTO teachers (name, username, password) VALUES (?, ?, ?)")->execute(['Pak Joko', 'guru1', $pw]);
$teacher_id = $pdo->lastInsertId();

// create classes 7A..7H, 8A..8H, 9A..9H (3 grades x 8 sections = 24 classes)
$grades = [7,8,9];
$sections = range('A','H');

foreach ($grades as $g) {
    foreach ($sections as $s) {
        $className = "{$g}{$s}";
        $pdo->prepare("INSERT INTO classes (name, teacher_id) VALUES (?, ?)")->execute([$className, $teacher_id]);
        $class_id = $pdo->lastInsertId();
        // create 32 students per class
        for ($i = 1; $i <= 32; $i++) {
            $studentName = "Siswa {$className} - " . str_pad($i, 2, '0', STR_PAD_LEFT);
            $pdo->prepare("INSERT INTO students (name, class_id) VALUES (?, ?)")->execute([$studentName, $class_id]);
        }
    }
}
echo "Seeding done. Teacher: guru1 / password123\n";
