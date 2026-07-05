<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin();
$userId = currentUserId();
$error = '';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

// Pastikan habit ini benar-benar milik user yang sedang login
$stmt = $pdo->prepare('SELECT * FROM habits WHERE id = :id AND user_id = :uid');
$stmt->execute(['id' => $id, 'uid' => $userId]);
$habit = $stmt->fetch();

if (!$habit) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama_habit'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '') ?: 'Umum';

    if ($nama === '') {
        $error = 'Nama habit wajib diisi.';
    } else {
        $stmt = $pdo->prepare(
            'UPDATE habits SET nama_habit = :nama, kategori = :kategori
             WHERE id = :id AND user_id = :uid'
        );
        $stmt->execute([
            'nama' => $nama, 'kategori' => $kategori,
            'id' => $id, 'uid' => $userId,
        ]);

        header('Location: dashboard.php');
        exit;
    }
}

$pageTitle = 'Edit Habit - Habit Tracker';
require_once __DIR__ . '/includes/header.php';
?>

<div class="max-w-md mx-auto bg-white p-6 rounded-xl shadow">
    <h1 class="text-xl font-bold mb-4">Edit Habit</h1>

    <?php if ($error): ?>
        <p class="bg-red-100 text-red-600 text-sm p-2 rounded mb-3"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" class="space-y-3">
        <input type="hidden" name="id" value="<?php echo $habit['id']; ?>">
        <div>
            <label class="text-sm font-medium">Nama Habit</label>
            <input type="text" name="nama_habit" required
                   value="<?php echo htmlspecialchars($habit['nama_habit']); ?>"
                   class="w-full border rounded px-3 py-2 mt-1">
        </div>
        <div>
            <label class="text-sm font-medium">Kategori</label>
            <input type="text" name="kategori"
                   value="<?php echo htmlspecialchars($habit['kategori']); ?>"
                   class="w-full border rounded px-3 py-2 mt-1">
        </div>
        <div class="flex gap-2">
            <button type="submit"
                    class="bg-emerald-600 text-white px-4 py-2 rounded hover:bg-emerald-700">
                Simpan Perubahan
            </button>
            <a href="dashboard.php" class="px-4 py-2 rounded border">Batal</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
