<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();
$userId = currentUserId();

// Filter kategori (opsional)
$filterKategori = trim($_GET['kategori'] ?? '');

$sql = 'SELECT * FROM habits WHERE user_id = :uid';
$params = ['uid' => $userId];

if ($filterKategori !== '') {
    $sql .= ' AND kategori = :kategori';
    $params['kategori'] = $filterKategori;
}
$sql .= ' ORDER BY created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$habits = $stmt->fetchAll();

// Ambil daftar kategori unik milik user (untuk dropdown filter)
$stmtKategori = $pdo->prepare(
    'SELECT DISTINCT kategori FROM habits WHERE user_id = :uid ORDER BY kategori'
);
$stmtKategori->execute(['uid' => $userId]);
$kategoriList = $stmtKategori->fetchAll(PDO::FETCH_COLUMN);

$today = (new DateTime('today'))->format('Y-m-d');

$pageTitle = 'Dashboard - Habit Tracker';
require_once __DIR__ . '/includes/header.php';
?>

<div class="flex flex-wrap justify-between items-center gap-3 mb-6">
    <h1 class="text-2xl font-bold">Dashboard Kebiasaan</h1>
    <a href="habit_add.php"
       class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-emerald-700">
        + Tambah Habit
    </a>
</div>

<?php if (!empty($kategoriList)): ?>
<form method="GET" class="mb-6 flex items-center gap-2 text-sm">
    <label>Filter kategori:</label>
    <select name="kategori" onchange="this.form.submit()"
            class="border rounded px-2 py-1">
        <option value="">Semua</option>
        <?php foreach ($kategoriList as $k): ?>
            <option value="<?php echo htmlspecialchars($k); ?>"
                <?php echo $filterKategori === $k ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($k); ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>
<?php endif; ?>

<?php if (empty($habits)): ?>
    <div class="bg-white rounded-xl shadow p-8 text-center text-gray-500">
        Belum ada habit. Klik <strong>"+ Tambah Habit"</strong> untuk mulai melacak kebiasaanmu.
    </div>
<?php endif; ?>

<div class="space-y-6">
<?php foreach ($habits as $habit): ?>
    <?php
        $streak  = getCurrentStreak($pdo, (int) $habit['id']);
        $rate    = getSuccessRate($pdo, (int) $habit['id'], $habit['created_at']);
        $logMap  = getLastNDaysLog($pdo, (int) $habit['id'], 34); // ~5 minggu
        $doneToday = $logMap[$today] ?? false;
    ?>
    <div class="bg-white rounded-xl shadow p-5" id="habit-card-<?php echo $habit['id']; ?>">
        <div class="flex flex-wrap justify-between items-start gap-3 mb-3">
            <div>
                <h2 class="font-semibold text-lg">
                    <?php echo htmlspecialchars($habit['nama_habit']); ?>
                </h2>
                <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">
                    <?php echo htmlspecialchars($habit['kategori']); ?>
                </span>
            </div>

            <div class="flex items-center gap-2">
                <a href="habit_edit.php?id=<?php echo $habit['id']; ?>"
                   class="text-xs text-blue-500 hover:underline">Edit</a>
                <a href="habit_delete.php?id=<?php echo $habit['id']; ?>"
                   onclick="return confirm('Yakin hapus habit ini beserta semua riwayatnya?');"
                   class="text-xs text-red-500 hover:underline">Hapus</a>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-4 mb-4 text-sm">
            <span class="font-medium text-orange-500">🔥 Streak: <?php echo $streak; ?> hari</span>
            <span class="text-gray-500">Konsistensi: <?php echo $rate; ?>%</span>

            <button
                class="ml-auto toggle-btn px-4 py-1.5 rounded-lg text-sm font-medium
                       <?php echo $doneToday ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-600'; ?>"
                data-habit-id="<?php echo $habit['id']; ?>"
                data-date="<?php echo $today; ?>">
                <?php echo $doneToday ? '✔ Selesai Hari Ini' : 'Tandai Selesai Hari Ini'; ?>
            </button>
        </div>

        <!-- Grid Kalender Streak (mirip GitHub contribution graph) -->
        <div class="grid grid-cols-7 gap-1 w-fit" id="grid-<?php echo $habit['id']; ?>">
            <?php foreach ($logMap as $date => $done): ?>
                <div title="<?php echo $date; ?>"
                     class="w-4 h-4 rounded-sm <?php echo $done ? 'bg-emerald-500' : 'bg-gray-200'; ?>">
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endforeach; ?>
</div>

<script src="assets/js/app.js"></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
