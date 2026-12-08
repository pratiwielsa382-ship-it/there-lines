<?php
declare(strict_types=1);
require __DIR__ . '/../bootstrap.php';
require __DIR__ . '/../includes/layout.php';

if (isset($_GET['keluar'])) {
    unset($_SESSION['admin']);
    header('Location: ../index.php');
    exit;
}
if (!empty($_SESSION['admin'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = (string) ($_POST['username'] ?? '');
    $pass = (string) ($_POST['password'] ?? '');
    if (hash_equals(ADMIN_USER, $user) && hash_equals(ADMIN_PASS, $pass)) {
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
        header('Location: index.php');
        exit;
    }
    $error = 'Username atau password salah.';
}

tampilHeader('Login Admin', '../', false);
?>
<main class="wrap">
    <div class="login">
        <h2 style="margin-bottom:20px">Login Admin</h2>
        <?php if ($error): ?><div class="alert err"><?= e($error) ?></div><?php endif; ?>
        <form method="post">
            <div class="baris"><label>Username</label><input type="text" name="username" required autofocus></div>
            <div class="baris"><label>Password</label><input type="password" name="password" required></div>
            <button class="btn" type="submit">Masuk</button>
        </form>
    </div>
</main>
<?php tampilFooter('../'); ?>
