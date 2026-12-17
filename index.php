<?php
// index.php — Front Controller Lomoland (?hal=...) sesuai SDD v2.0.0
require_once __DIR__ . '/config/config.php';

$hal = $_GET['hal'] ?? '';
if ($hal === '') {
    if (!empty($_SESSION['user']))     $hal = 'admin_produk';
    elseif (!empty($_SESSION['customer'])) $hal = 'beranda';
    else $hal = 'login';
}

switch ($hal) {
    // --- Autentikasi ---
    case 'login':
        require_once __DIR__ . '/app/controllers/Login.php';
        (new Login())->tampilkan();
        break;

    case 'daftar':
        require_once __DIR__ . '/app/controllers/Registrasi.php';
        (new Registrasi())->tampilkan();
        break;

    case 'logout':
        require_once __DIR__ . '/app/controllers/Login.php';
        (new Login())->logout();
        break;

    // --- Administrator ---
    case 'admin_beranda':
        require_once __DIR__ . '/app/controllers/EditDataProduk.php';
        (new EditDataProduk())->beranda();
        break;

    case 'admin_produk':
        require_once __DIR__ . '/app/controllers/EditDataProduk.php';
        (new EditDataProduk())->daftar();
        break;

    case 'admin_produk_proses':
        require_once __DIR__ . '/app/controllers/EditDataProduk.php';
        (new EditDataProduk())->proses();
        break;

    // --- Customer ---
    case 'beranda':
        require_once __DIR__ . '/app/controllers/Katalog.php';
        (new Katalog())->tampilkan();
        break;

    case 'keranjang':
        require_once __DIR__ . '/app/controllers/Keranjang.php';
        (new Keranjang())->tampilkan();
        break;

    case 'keranjang_proses':
        require_once __DIR__ . '/app/controllers/Keranjang.php';
        (new Keranjang())->proses();
        break;

    case 'transaksi':
        require_once __DIR__ . '/app/controllers/Transaksi.php';
        (new Transaksi())->tampilkan();
        break;

    case 'profil':
        require_once __DIR__ . '/app/controllers/Profil.php';
        (new Profil())->tampilkan();
        break;

    default:
        redirect(hal('login'));
}
