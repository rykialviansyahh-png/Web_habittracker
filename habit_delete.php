<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin();
$userId = currentUserId();
$id = (int) ($_GET['id'] ?? 0);

// Hanya hapus jika habit ini milik user yang login (mencegah IDOR)
$stmt = $pdo->prepare('DELETE FROM habits WHERE id = :id AND user_id = :uid');
$stmt->execute(['id' => $id, 'uid' => $userId]);

header('Location: dashboard.php');
exit;
