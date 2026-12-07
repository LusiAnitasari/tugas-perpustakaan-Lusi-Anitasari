<?php

session_start();
$_SESSION = [];

// hapus cookie secsion (PHPESSID) di browser
// session_destroy() hanya menghapus data session di server,
// sedangakn cookie dibrowser harus dihapus sendiri
if (ini_get("session.use_cookies")) {               // cek apakah session menggunakan cookie
    $p = session_get_cookie_params();               // ambil pengaturan cookie
    setcookie(
        session_name(),                             // nama cookie session
        '',                                         // isi cookie dikosongkan
        time() - 42000,                             // waktu kadaluarsa cookie diatur ke masa lalu  
        $p["path"],                                 // path harus sama dengan pengaturan cookie session
        $p["domain"],                               // domain harus sama dengan pengaturan cookie session   
        $p["secure"],                               // true jika cookie hanya dikirim melalui HTTPS
        $p["httponly"]                              // true jika cookie hanya bisa diakses melalui protokol HTTP
    );
}

session_destroy();                                   // hapus data session di server
header("Location: login.php");                       
exit;
?>