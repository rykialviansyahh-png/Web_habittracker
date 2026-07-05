<?php
/**
 * Kumpulan fungsi bantu untuk logika habit tracker:
 * - Menghitung streak berjalan
 * - Menghitung persentase konsistensi
 * - Menyiapkan data kalender (mirip GitHub contribution graph)
 */

/**
 * Menghitung streak (rentetan hari berturut-turut) yang masih berjalan
 * sampai hari ini (atau kemarin jika hari ini belum dicentang).
 */
function getCurrentStreak(PDO $pdo, int $habitId): int
{
    $stmt = $pdo->prepare(
        "SELECT tanggal FROM habit_logs
         WHERE habit_id = :id AND status = 1
         ORDER BY tanggal DESC"
    );
    $stmt->execute(['id' => $habitId]);
    $dates = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (empty($dates)) {
        return 0;
    }

    $streak = 0;
    $today = new DateTime('today');
    $cursor = clone $today;

    // Kalau hari ini belum dicentang, mulai hitung dari kemarin
    if ($dates[0] !== $today->format('Y-m-d')) {
        $cursor->modify('-1 day');
    }

    $dateSet = array_flip($dates);

    while (isset($dateSet[$cursor->format('Y-m-d')])) {
        $streak++;
        $cursor->modify('-1 day');
    }

    return $streak;
}

/**
 * Menghitung persentase konsistensi sejak habit dibuat sampai hari ini.
 */
function getSuccessRate(PDO $pdo, int $habitId, string $createdAt): float
{
    $created = new DateTime($createdAt);
    $today = new DateTime('today');
    $totalDays = (int) $created->diff($today)->days + 1;

    if ($totalDays <= 0) {
        return 0.0;
    }

    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM habit_logs WHERE habit_id = :id AND status = 1"
    );
    $stmt->execute(['id' => $habitId]);
    $doneDays = (int) $stmt->fetchColumn();

    return round(($doneDays / $totalDays) * 100, 1);
}

/**
 * Mengambil data log untuk N hari terakhir, dipakai untuk menampilkan
 * grid kalender streak (mirip GitHub contribution graph).
 *
 * @return array<string,bool> tanggal (Y-m-d) => sudah selesai atau belum
 */
function getLastNDaysLog(PDO $pdo, int $habitId, int $days = 35): array
{
    $stmt = $pdo->prepare(
        "SELECT tanggal, status FROM habit_logs
         WHERE habit_id = :id
         AND tanggal >= DATE_SUB(CURDATE(), INTERVAL :days DAY)"
    );
    $stmt->bindValue(':id', $habitId, PDO::PARAM_INT);
    $stmt->bindValue(':days', $days, PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll();

    $log = [];
    foreach ($rows as $row) {
        $log[$row['tanggal']] = (bool) $row['status'];
    }

    // Pastikan semua tanggal dalam rentang ada di array (default false)
    $result = [];
    $cursor = new DateTime("-{$days} days");
    $end = new DateTime('today');
    while ($cursor <= $end) {
        $key = $cursor->format('Y-m-d');
        $result[$key] = $log[$key] ?? false;
        $cursor->modify('+1 day');
    }

    return $result;
}
