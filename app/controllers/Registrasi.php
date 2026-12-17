<?php
// app/controllers/Registrasi.php — Pendaftaran Akun Customer (SDD ACT-001, UI-002)

class Registrasi {
    public function tampilkan() {
        if (!empty($_SESSION['user']))     redirect(hal('admin_produk'));
        if (!empty($_SESSION['customer'])) redirect(hal('beranda'));

        $errors = [];
        $old = ['nama_lengkap' => '', 'email' => '', 'telepon' => ''];

        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            csrf_check();
            $old['nama_lengkap'] = trim($_POST['nama_lengkap'] ?? '');
            $old['email']        = strtolower(trim($_POST['email'] ?? ''));
            $old['telepon']      = preg_replace('/[^0-9]/', '', $_POST['telepon'] ?? '');
            $password            = $_POST['password'] ?? '';
            $konfirmasi          = $_POST['konfirmasi'] ?? '';

            $errors = $this->daftarAkun($old['nama_lengkap'], $old['email'], $old['telepon'], $password, $konfirmasi);
            if (!$errors) {
                flash('success', 'Akun Berhasil Dibuat');
                redirect(hal('login'));
            }
        }

        render('auth', 'auth/daftar_akun', [
            'title'      => 'Daftar Akun',
            'headline'   => '<span class="hl-soft">Buat</span> Akun Lomoland',
            'headlineSm' => true,
            'lead'       => 'Mulai perjalananmu bersama kami untuk menjelajahi kamera analog & aksesori terbaik.',
            'errors'     => $errors,
            'old'        => $old,
        ]);
    }

    public function daftarAkun($nama, $email, $telepon, $password, $konfirmasi) {
        $errors = [];
        if ($nama === '' || mb_strlen($nama) < 3)               $errors['nama_lengkap'] = 'Isian Tidak Valid (minimal 3 karakter).';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))         $errors['email']        = 'Format email tidak valid.';
        if (!preg_match('/^[0-9]{10,13}$/', $telepon))          $errors['telepon']      = 'Nomor handphone harus 10–13 digit angka.';
        if (strlen($password) < 8)                              $errors['password']     = 'Password minimal 8 karakter.';
        if ($password !== $konfirmasi)                          $errors['konfirmasi']   = 'Konfirmasi password tidak sama.';

        if ($errors) return $errors;

        $db = new KoneksiDatabase();
        $ada = $db->eksekusiQuerySelect("SELECT kode_customer FROM customer WHERE email = ? LIMIT 1", [$email]);
        if ($ada) {
            $db->tutupKoneksi();
            return ['email' => 'Email sudah terdaftar, silakan masuk.'];
        }

        $db->eksekusiQueryUpdate(
            "INSERT INTO customer (nama_lengkap, email, telepon, password, email_terverifikasi, status_akun)
             VALUES (?, ?, ?, ?, 1, 'Aktif')",
            [$nama, $email, $telepon, password_hash($password, PASSWORD_DEFAULT)]
        );
        $db->tutupKoneksi();
        return [];
    }
}
