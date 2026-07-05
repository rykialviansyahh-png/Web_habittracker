<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = :u');
    $stmt->execute(['u' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']   = (int) $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Username atau password salah.';
    }
}

$pageTitle = 'Login - Habit Tracker';
require_once __DIR__ . '/includes/header.php';
?>

<div class="max-w-sm mx-auto mt-10 bg-white p-6 rounded-xl shadow">
    <h1 class="text-xl font-bold mb-4 text-center">Login</h1>

    <?php if ($error): ?>
        <p class="bg-red-100 text-red-600 text-sm p-2 rounded mb-3"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" class="space-y-3">
        <div>
            <label class="text-sm font-medium">Username</label>
            <input type="text" name="username" required
                   class="w-full border rounded px-3 py-2 mt-1">
        </div>
        <div>
            <label class="text-sm font-medium">Password</label>
            <input type="password" name="password" required
                   class="w-full border rounded px-3 py-2 mt-1">
        </div>
        <button type="submit"
                class="w-full bg-emerald-600 text-white py-2 rounded hover:bg-emerald-700">
            Login
        </button>
    </form>

    <p class="text-sm text-center mt-4">
        Belum punya akun? <a href="register.php" class="text-emerald-600 hover:underline">Daftar</a>
    </p>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
