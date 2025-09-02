<?php
session_start();
include '../conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $sql = "SELECT * FROM users WHERE username='$username'";
    $res = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($res);
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login SecuritySky</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <form method="post" class="bg-white p-8 rounded shadow w-80">
        <h2 class="text-xl font-bold mb-4">Login</h2>
        <?php if (!empty($error)): ?>
            <div class="mb-2 text-red-500"><?= $error ?></div>
        <?php endif; ?>
        <input type="text" name="username" placeholder="Username" required class="mb-3 w-full px-3 py-2 border rounded" />
        <input type="password" name="password" placeholder="Password" required class="mb-3 w-full px-3 py-2 border rounded" />
        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded">Login</button>
        <a href="register.php" class="block mt-4 text-blue-600 hover:underline text-center">Register</a>
    </form>
</body>
</html>