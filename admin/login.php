<?php
session_start();
if (isset($_SESSION['admin'])) {
    header("Location: ../admin/admin.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pass = $_POST['password'];
    // Password set ke: "admin123"
    if ($pass == "admin123") {
        $_SESSION['admin'] = true;
        header("Location: ../admin/admin.php");
        exit;
    } else {
        $error = "Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="display:flex; justify-content:center; align-items:center; height:100vh;">
    <div class="card" style="width: 300px;">
        <h2>🔐 Login Admin</h2>
        <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
        <form method="POST">
            <input type="password" name="password" placeholder="Masukkan Password..." required>
            <button type="submit" style="width:100%">Masuk</button>
        </form>
        <br>
        <a href="../index.php" style="font-size:0.8rem">Kembali ke Home</a>
    </div>
</body>
</html>