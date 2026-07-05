<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$userId  = currentUserId();
$habitId = (int) ($_POST['habit_id'] ?? 0);
$tanggal = $_POST['tanggal'] ?? date('Y-m-d');

// Validasi kepemilikan habit
$stmt = $pdo->prepare('SELECT id, created_at FROM habits WHERE id = :id AND user_id = :uid');
$stmt->execute(['id' => $habitId, 'uid' => $userId]);
$habit = $stmt->fetch();

if (!$habit) {
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden']);
    exit;
}

// Cek apakah log untuk tanggal ini sudah ada
$stmt = $pdo->prepare(
    'SELECT id, status FROM habit_logs WHERE habit_id = :hid AND tanggal = :tgl'
);
$stmt->execute(['hid' => $habitId, 'tgl' => $tanggal]);
$existing = $stmt->fetch();

if ($existing) {
    $newStatus = $existing['status'] ? 0 : 1;
    $stmt = $pdo->prepare('UPDATE habit_logs SET status = :status WHERE id = :id');
    $stmt->execute(['status' => $newStatus, 'id' => $existing['id']]);
} else {
    $newStatus = 1;
    $stmt = $pdo->prepare(
        'INSERT INTO habit_logs (habit_id, tanggal, status) VALUES (:hid, :tgl, 1)'
    );
    $stmt->execute(['hid' => $habitId, 'tgl' => $tanggal]);
}

echo json_encode([
    'success'   => true,
    'status'    => (bool) $newStatus,
    'streak'    => getCurrentStreak($pdo, $habitId),
    'rate'      => getSuccessRate($pdo, $habitId, $habit['created_at']),
]);
