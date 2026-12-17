<?php
// app/controllers/Login.php — Autentikasi Admin & Customer (SDD ACT-001, SEQ-001)

class Login {
    public function tampilkan() {
        if (!empty($_SESSION['user']))     redirect(hal('admin_produk'));
        if (!empty($_SESSION['customer'])) redirect(hal('beranda'));

        $error = '';
        $username = '';
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            csrf_check();
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($username === '' || $password === '') {
                $error = 'Wajib Diisi';
            } else {
                $role = $this->validasiLogin($username, $password);
                if ($role === 'admin')    redirect(hal('admin_produk'));
                if ($role === 'customer') redirect(hal('beranda'));
                $error = 'Username atau Password Salah';
            }
        }

        render('auth', 'auth/login', [
            'title'     => 'Masuk',
            'headline'  => '<span class="hl-soft">Sistem</span> Penjualan &amp;<br>Inventaris Lomoland',
            'lead'      => 'Kelola katalog produk fotografi, data pelanggan, dan transaksi secara real-time dengan aman dan efisien.',
            'error'     => $error,
            'username'  => $username,
        ]);
    }

    public function validasiLogin($username, $password) {
        $db = new KoneksiDatabase();

        // 1. Cek tabel user (Administrator — bcrypt sesuai SDD Tabel 4.3)
        $admin = $db->eksekusiQuerySelect("SELECT id_user, `user`, password FROM `user` WHERE `user` = ? LIMIT 1", [$username]);
        if ($admin && password_verify($password, $admin[0]['password'])) {
            session_regenerate_id(true);
            $_SESSION['user']    = $admin[0]['user'];
            $_SESSION['id_user'] = (int) $admin[0]['id_user'];
            unset($_SESSION['customer'], $_SESSION['customer_nama']);
            $db->tutupKoneksi();
            return 'admin';
        }

        // 2. Cek tabel customer (email — bcrypt sesuai SDD Tabel 4.6)
        $cust = $db->eksekusiQuerySelect(
            "SELECT kode_customer, nama_lengkap, password FROM customer WHERE email = ? LIMIT 1",
            [strtolower($username)]
        );
        $db->tutupKoneksi();

        if ($cust && password_verify($password, $cust[0]['password'])) {
            session_regenerate_id(true);
            $_SESSION['customer']      = (int) $cust[0]['kode_customer'];
            $_SESSION['customer_nama'] = $cust[0]['nama_lengkap'];
            unset($_SESSION['user'], $_SESSION['id_user']);
            return 'customer';
        }

        return false;
    }

    public function logout() {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        session_start();
        flash('success', 'Anda telah keluar dari sistem.');
        redirect(hal('login'));
    }
}
