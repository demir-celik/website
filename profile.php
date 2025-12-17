<?php
// Oturumu başlatıyoruz
session_start();

// Örnek veri: Normalde bu bilgiler veritabanından (MySQL) çekilir.
// if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$user = [
    'ad_soyad' => 'Test Deneme',
    'eposta'   => 'test@deneme.com',
    'unvan'    => 'Lorme ipsum',
    'konum'    => 'İstanbul, Türkiye',
    'bio'      => 'Lorme ipsum Lorme ipsum Lorme ipsum'
];
?>

<!-- <!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profilim - <?php echo $user['ad_soyad']; ?></title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .profile-card { background: #fff; width: 350px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); text-align: center; padding: 30px; }
        .profile-card img { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 5px solid #e1e8ee; }
        .profile-card h2 { margin: 15px 0 5px; color: #333; }
        .profile-card p.title { color: #777; font-size: 14px; margin-bottom: 15px; }
        .profile-card p.bio { font-size: 15px; color: #555; line-height: 1.5; margin-bottom: 20px; }
        .btn-edit { background-color: #3498db; color: white; padding: 10px 20px; border: none; border-radius: 5px; text-decoration: none; display: inline-block; transition: 0.3s; }
        .btn-edit:hover { background-color: #2980b9; }
    </style>
</head>
<body>

<div class="profile-card">
    <h2><?php echo $user['ad_soyad']; ?></h2>
    <p class="title"><?php echo $user['unvan']; ?></p>
    <p><strong>E-posta:</strong> <?php echo $user['eposta']; ?></p>
    <p><strong>Konum:</strong> <?php echo $user['konum']; ?></p>
    <p class="bio"><?php echo $user['bio']; ?></p>
    
    <a href="profil-duzenle" class="btn-edit">Profili Düzenle</a>
</div>

</body>
</html> -->

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Profilim</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="profile-container">

    <div class="profile-card">
        <div class="avatar">
            <img src="<?= $user['avatar'] ?? 'default.png' ?>" alt="Profil">
        </div>

        <h2><?= htmlspecialchars($user["name"] ?? "İsimsiz") ?></h2>
        <p><?= htmlspecialchars($user["email"]) ?></p>
    </div>

    <div class="profile-form">
        <h3>Profili Güncelle</h3>

        <form action="update_profile.php" method="POST" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Ad Soyad" value="<?= htmlspecialchars($user['name']) ?>">
            <input type="file" name="avatar">
            <button type="submit">Kaydet</button>
        </form>
    </div>

</div>

</body>
</html>