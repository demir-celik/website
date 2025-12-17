<?php
session_start();
session_unset(); // Tüm session değişkenlerini temizle
session_destroy(); // Oturumu tamamen yok et

header("location: /website/login");
exit;
?>