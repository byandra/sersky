<?php
include '../conn.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    // Cek username sudah ada
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Username sudah terdaftar!";
    } else {
        $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
        if (mysqli_query($conn, $sql)) {
            $success = "Registrasi berhasil! Silakan login.";
        } else {
            $error = "Registrasi gagal!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register SecuritySky</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <form method="post" class="bg-white p-8 rounded shadow w-80">
        <h2 class="text-xl font-bold mb-4">Register</h2>
        <?php if (!empty($error)): ?>
            <div class="mb-2 text-red-500"><?= $error ?></div>
        <?php elseif (!empty($success)): ?>
            <div class="mb-2 text-green-500"><?= $success ?></div>
        <?php endif; ?>
        <input type="text" name="username" placeholder="Username" required class="mb-3 w-full px-3 py-2 border rounded" />
        <input type="password" name="password" placeholder="Password" required class="mb-3 w-full px-3 py-2 border rounded" />
        <select name="role" class="mb-3 w-full px-3 py-2 border rounded">
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>
        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded">Register</button>
        <a href="formlogin.php" class="block mt-4 text-blue-600 hover:underline text-center">Login</a>
    </form>
</body>
</html>