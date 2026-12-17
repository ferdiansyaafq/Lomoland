<?php
// app/controllers/Profil.php — Kelola Profil, Foto Profil, & Alamat (SDD ACT-004, SEQ-004, UI-009)

class Profil {
    public function tampilkan() {
        require_customer();
        $idCust = (int) $_SESSION['customer'];

        $db = new KoneksiDatabase();
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            csrf_check();
            $aksi = $_POST['aksi'] ?? 'ubah_profil';

            if ($aksi === 'ubah_foto') {
                $this->ubahFoto($db, $idCust);
            } elseif ($aksi === 'tambah_alamat' || $aksi === 'ubah_alamat') {
                $this->simpanAlamat($db, $idCust, $aksi);
            } else {
                $this->ubahProfil($db, $idCust);
            }
            $db->tutupKoneksi();
            redirect(hal('profil'));
        }

        $customer = $db->eksekusiQuerySelect("SELECT * FROM customer WHERE kode_customer = ? LIMIT 1", [$idCust])[0] ?? [];
        $alamatList = $db->eksekusiQuerySelect(
            "SELECT * FROM alamat WHERE kode_customer = ? ORDER BY is_utama DESC, id_alamat ASC",
            [$idCust]
        );
        $db->tutupKoneksi();

        render('customer', 'customer/profil', [
            'title'      => 'Profil',
            'active'     => 'profil',
            'breadcrumb' => [['Beranda', hal('beranda')], ['Profil', null]],
            'customer'   => $customer,
            'alamatList' => $alamatList,
        ]);
    }

    private function ubahProfil(KoneksiDatabase $db, $idCust) {
        $nama    = trim($_POST['nama_lengkap'] ?? '');
        $telepon = preg_replace('/[^0-9]/', '', $_POST['telepon'] ?? '');
        $tgl     = trim($_POST['tanggal_lahir'] ?? '');
        $jk      = $_POST['jenis_kelamin'] ?? null;

        if ($nama === '' || !preg_match('/^[0-9]{10,13}$/', $telepon)) {
            flash('error', 'Format Tidak Sesuai');
            return;
        }

        $tglVal = preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl) ? $tgl : null;
        $jkVal  = in_array($jk, ['Laki-laki', 'Perempuan'], true) ? $jk : null;

        $db->eksekusiQueryUpdate(
            "UPDATE customer SET nama_lengkap = ?, telepon = ?, tanggal_lahir = ?, jenis_kelamin = ? WHERE kode_customer = ?",
            [$nama, $telepon, $tglVal, $jkVal, $idCust]
        );
        $_SESSION['customer_nama'] = $nama;
        flash('success', 'Informasi Berhasil Diperbarui');
    }

    private function ubahFoto(KoneksiDatabase $db, $idCust) {
        if (empty($_FILES['foto_profil']['name']) || ($_FILES['foto_profil']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            flash('error', 'Format atau Ukuran Tidak Sesuai');
            return;
        }
        $ext = strtolower(pathinfo($_FILES['foto_profil']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png'], true) || $_FILES['foto_profil']['size'] > 2 * 1024 * 1024) {
            flash('error', 'Format atau Ukuran Tidak Sesuai');
            return;
        }
        $dir = BASE_PATH . '/assets/images/profil/';
        if (!is_dir($dir)) mkdir($dir, 0777, true);

        $namaFile = 'cust_' . $idCust . '_' . time() . '.' . $ext;
        if (!move_uploaded_file($_FILES['foto_profil']['tmp_name'], $dir . $namaFile)) {
            flash('error', 'Gagal menyimpan foto profil.');
            return;
        }
        $db->eksekusiQueryUpdate(
            "UPDATE customer SET foto_profil = ? WHERE kode_customer = ?",
            ['assets/images/profil/' . $namaFile, $idCust]
        );
        flash('success', 'Foto profil berhasil diperbarui.');
    }

    private function simpanAlamat(KoneksiDatabase $db, $idCust, $aksi) {
        $idAlamat = (int) ($_POST['id_alamat'] ?? 0);
        $label    = trim($_POST['label_alamat'] ?? 'Rumah');
        $penerima = trim($_POST['nama_penerima'] ?? '');
        $telepon  = preg_replace('/[^0-9]/', '', $_POST['telepon_penerima'] ?? '');
        $lengkap  = trim($_POST['alamat_lengkap'] ?? '');
        $utama    = !empty($_POST['is_utama']) ? 1 : 0;

        if ($penerima === '' || !preg_match('/^[0-9]{10,13}$/', $telepon) || $lengkap === '') {
            flash('error', 'Format Tidak Sesuai');
            return;
        }

        if ($utama === 1) {
            $db->eksekusiQueryUpdate("UPDATE alamat SET is_utama = 0 WHERE kode_customer = ?", [$idCust]);
        }

        if ($aksi === 'ubah_alamat' && $idAlamat > 0) {
            $db->eksekusiQueryUpdate(
                "UPDATE alamat SET label_alamat = ?, nama_penerima = ?, telepon_penerima = ?, alamat_lengkap = ?, is_utama = ?
                 WHERE id_alamat = ? AND kode_customer = ?",
                [$label ?: 'Rumah', $penerima, $telepon, $lengkap, $utama, $idAlamat, $idCust]
            );
        } else {
            // Jika belum punya alamat sama sekali, otomatis jadikan utama
            $ada = $db->eksekusiQuerySelect("SELECT COUNT(*) AS n FROM alamat WHERE kode_customer = ?", [$idCust])[0]['n'];
            if ((int) $ada === 0) $utama = 1;
            $db->eksekusiQueryUpdate(
                "INSERT INTO alamat (kode_customer, label_alamat, nama_penerima, telepon_penerima, alamat_lengkap, is_utama)
                 VALUES (?, ?, ?, ?, ?, ?)",
                [$idCust, $label ?: 'Rumah', $penerima, $telepon, $lengkap, $utama]
            );
        }
        flash('success', 'Alamat Berhasil Diperbarui');
    }
}
