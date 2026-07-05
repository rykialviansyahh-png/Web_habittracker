<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Habit Tracker'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen text-gray-800">

<?php if (isLoggedIn()): ?>
<nav class="bg-white border-b shadow-sm">
    <div class="max-w-5xl mx-auto px-4 py-3 flex justify-between items-center">
        <a href="dashboard.php" class="font-bold text-lg text-emerald-600">🔥 Habit Tracker</a>
        <div class="flex items-center gap-4 text-sm">
            <span class="text-gray-500">Halo, <?php echo htmlspecialchars(currentUserName()); ?></span>
            <a href="logout.php" class="text-red-500 hover:underline">Logout</a>
        </div>
    </div>
</nav>
<?php endif; ?>

<main class="max-w-5xl mx-auto px-4 py-6">
