
<?php
/* 🔹 ÖRNEK SİPARİŞLER (DB YOK) */
$orders = [
    [
        "id" => 1,
        "order_number" => "ORD-2025-001",
        "total_price" => 1499.90,
        "status" => "Kargoda",
        "created_at" => "2025-01-10 14:30:00"
    ],
    [
        "id" => 2,
        "order_number" => "ORD-2025-002",
        "total_price" => 349.50,
        "status" => "Tamamlandı",
        "created_at" => "2025-01-05 09:15:00"
    ],
    [
        "id" => 3,
        "order_number" => "ORD-2025-003",
        "total_price" => 799.00,
        "status" => "Beklemede",
        "created_at" => "2025-01-15 18:40:00"
    ]
];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Siparişlerim</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background: #343a40; color: white; }
        .nav-link { color: rgba(255,255,255,.8); border-radius: 5px; margin-bottom: 5px; }
        .nav-link:hover, .nav-link.active { background: #495057; color: white; }
        .card-icon { font-size: 2rem; opacity: 0.3; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse p-3">
            <h4 class="text-center mb-4">Müşteri Paneli</h4>
            <ul class="nav flex-column">
                <li class="nav-item"><a href="/website/dashboard" class="nav-link active"><i class="fa fa-home me-2"></i> Panel</a></li>
                <li class="nav-item"><a href="/website/orders" class="nav-link"><i class="fa fa-users me-2"></i> Siparişlerim</a></li>
                <li class="nav-item"><a href="/website/messages" class="nav-link"><i class="fa fa-chart-line me-2"></i> Mesajlarım</a></li>
                <!-- <li class="nav-item"><a href="#" class="nav-link"><i class="fa fa-cog me-2"></i> Profilim</a></li> -->
                <li class="nav-item"><button class="nav-link" onclick="getUsers(1)"><i class="fa fa-cog me-2"></i> Profilim</button></li>
                <hr>
                <li class="nav-item"><a href="logout" class="nav-link text-danger"><i class="fa fa-sign-out-alt me-2"></i> Çıkış Yap</a></li>
            </ul>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            

            <div class="card border-0 shadow-sm">
                <!-- <div class="card-header bg-white">
                    <h5 class="card-title mb-0">Son İşlemler</h5>
                    <div style='display:none;'>
                        <a href='/website/api/v1/getusers'>314432</a>
                        <a href='/website/api/v1/getusers?uid=1'>123321</a>
                    </div>
                </div> -->
                <div class="card-body" id="div_body">
                    <div class="orders-container">

                        <h2>Siparişlerim</h2>

                        <?php if (empty($orders)): ?>
                            <p class="empty">Henüz siparişiniz yok.</p>
                        <?php else: ?>
                            <table class="orders-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Sipariş No</th>
                                        <th>Tarih</th>
                                        <th>Durum</th>
                                        <th>Toplam</th>
                                        <th>Detay</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td><?= $order['id'] ?></td>
                                            <td><?= htmlspecialchars($order['order_number']) ?></td>
                                            <td><?= date("d.m.Y", strtotime($order['created_at'])) ?></td>
                                            <td>
                                                <span class="status <?= strtolower($order['status']) ?>">
                                                    <?= $order['status'] ?>
                                                </span>
                                            </td>
                                            <td><?= number_format($order['total_price'], 2) ?> ₺</td>
                                            <td>
                                                <a href="#" class="btn">
                                                    Görüntüle
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </main>
    </div>
</div>



</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function getUsers(userId){
        var data={"userId":userId};
        var actionUrl = "/website/api/v1/getusers";
        $.ajax({
        type: "GET",
        url: actionUrl,
        data: data, // serializes the form's elements.
        success: function(userData)
        {
          var parsed_data = JSON.parse(userData);
          var profile_div = `<div class="profile-card">
                                İsim Soyisim: <h2>`+parsed_data.username+`</h2>
                                E-posta: <h2>`+parsed_data.email+`</h2>
                                Son giriş: <h2>`+parsed_data.last_login+`</h2>
                                <a href="#" class="btn-edit">Profili Düzenle</a>
                            </div>`;
          var profile_div = `<div class="profile-container">

                                <div class="profile-card">
                                    <div class="avatar">
                                        <img src="profile.jpg" alt="Profil">
                                    </div>

                                    <h2>`+parsed_data.username+`</h2>
                                    <p>`+parsed_data.email+`</p>
                                </div>

                            </div>`;
          $("#div_body").html(profile_div);
        }
    });
    }
    
</script>
</html>