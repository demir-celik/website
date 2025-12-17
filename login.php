<?php
session_start();

// Eğer kullanıcı zaten giriş yapmışsa direkt dashboard'a gönder
if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true){
    header("location: /website/dashboard");
    exit;
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Basit bir kontrol (Gerçek projelerde veritabanı kullanılır)
    if ($username === 'emre@deneme.com' && $password === '123456') {
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        header("location: /website/dashboard");
    } else {
        $error = "Hatalı kullanıcı adı veya şifre!";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Yap</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-container">
    <h2>Giriş Yap</h2>

    <?php if($error) echo "<p style='color:red'>$error</p>"; ?>
        <form method="post">
            <input type="text" name="username" placeholder="email" required>
            <input type="password" name="password" placeholder="password" required>
            <button type="submit">Giriş Yap</button>
        </form>
</div>

</body>
</html>