<?php
// app/controllers/EditDataProduk.php — Manajemen & Update Data Produk Admin (SDD ACT-002, SEQ-002, UI-003, UI-004)

class EditDataProduk {
    public function beranda() {
        require_admin();
        $db = new KoneksiDatabase();
        $stat = $this->statistik($db);
        $trxStat = $db->eksekusiQuerySelect(
            "SELECT COUNT(*) AS total_trx, COALESCE(SUM(total), 0) AS total_omzet FROM transaksi"
        )[0];
        $recent = $db->eksekusiQuerySelect(
            "SELECT t.kode_transaksi, t.nama_penerima, t.total, t.status_transaksi, t.tanggal_transaksi,
                    m.nama_metode, (SELECT SUM(d.jumlah) FROM detail_transaksi d WHERE d.kode_transaksi = t.kode_transaksi) AS total_item
             FROM transaksi t
             JOIN metode_pengiriman m ON m.id_metode = t.id_metode
             ORDER BY t.tanggal_transaksi DESC
             LIMIT 5"
        );
        $db->tutupKoneksi();

        render('admin', 'admin/beranda', [
            'title'      => 'Beranda Admin',
            'active'     => 'beranda',
            'breadcrumb' => ['Beranda'],
            'stat'       => $stat,
            'trxStat'    => $trxStat,
            'recent'     => $recent,
        ]);
    }

    public function daftar() {
        require_admin();
        $cari    = trim($_GET['q'] ?? '');
        $filter  = (int) ($_GET['kategori'] ?? 0);
        $halaman = max(1, (int) ($_GET['page'] ?? 1));
        $perHal  = 5;

        $db = new KoneksiDatabase();
        $where = [];
        $params = [];
        if ($cari !== '') {
            $where[] = "(p.kode_produk LIKE ? OR p.nama_produk LIKE ? OR k.nama_kategori LIKE ? OR CONCAT('CAT-', LPAD(p.id_kategori, 2, '0')) LIKE ?)";
            $like = '%' . $cari . '%';
            array_push($params, $like, $like, $like, $like);
        }
        if ($filter > 0) {
            $where[] = "p.id_kategori = ?";
            $params[] = $filter;
        }
        $sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $total = (int) $db->eksekusiQuerySelect(
            "SELECT COUNT(*) AS n FROM produk p JOIN kategori k ON k.id_kategori = p.id_kategori $sqlWhere",
            $params
        )[0]['n'];

        $jumlahHal = max(1, (int) ceil($total / $perHal));
        $halaman   = min($halaman, $jumlahHal);
        $offset    = ($halaman - 1) * $perHal;

        $produk = $db->eksekusiQuerySelect(
            "SELECT p.*, k.nama_kategori
             FROM produk p
             JOIN kategori k ON k.id_kategori = p.id_kategori
             $sqlWhere
             ORDER BY p.kode_produk ASC
             LIMIT ? OFFSET ?",
            array_merge($params, [$perHal, $offset])
        );
        $kategori = $db->eksekusiQuerySelect("SELECT * FROM kategori ORDER BY id_kategori ASC");
        $stat     = $this->statistik($db);
        $kodeBaru = $this->kodeBerikutnya($db);
        $db->tutupKoneksi();

        $formLama = $_SESSION['form_produk'] ?? null;
        unset($_SESSION['form_produk']);

        render('admin', 'admin/data_produk', [
            'title'      => 'Data Produk',
            'active'     => 'produk',
            'breadcrumb' => ['Beranda', 'Data Produk'],
            'produk'     => $produk,
            'total'      => $total,
            'halaman'    => $halaman,
            'jumlahHal'  => $jumlahHal,
            'offset'     => $offset,
            'cari'       => $cari,
            'filter'     => $filter,
            'kategori'   => $kategori,
            'stat'       => $stat,
            'kodeBaru'   => $kodeBaru,
            'formLama'   => $formLama,
        ]);
    }

    public function cariProdukById($kode) {
        $db = new KoneksiDatabase();
        $r = $db->eksekusiQuerySelect("SELECT * FROM produk WHERE kode_produk = ? LIMIT 1", [$kode]);
        $db->tutupKoneksi();
        return $r[0] ?? null;
    }

    public function proses() {
        require_admin();
        csrf_check();
        $aksi = $_POST['aksi'] ?? '';

        if ($aksi === 'hapus') {
            $kode = strtoupper(trim($_POST['kode_produk'] ?? ''));
            $db = new KoneksiDatabase();
            $dipakai = $db->eksekusiQuerySelect("SELECT 1 FROM detail_transaksi WHERE kode_produk = ? LIMIT 1", [$kode]);
            if ($dipakai) {
                $db->tutupKoneksi();
                flash('error', "Produk {$kode} tidak dapat dihapus karena sudah tercatat pada transaksi.");
            } else {
                $db->eksekusiQueryUpdate("DELETE FROM produk WHERE kode_produk = ?", [$kode]);
                $db->tutupKoneksi();
                flash('success', "Produk {$kode} berhasil dihapus.");
            }
            redirect(hal('admin_produk'));
        }

        if ($aksi !== 'tambah' && $aksi !== 'update') {
            redirect(hal('admin_produk'));
        }

        $kode       = strtoupper(trim($_POST['kode_produk'] ?? ''));
        $nama       = trim($_POST['nama_produk'] ?? '');
        $idKategori = (int) ($_POST['id_kategori'] ?? 0);
        $stok       = isset($_POST['stok']) && $_POST['stok'] !== '' ? (int) $_POST['stok'] : -1;
        $hargaRaw   = preg_replace('/[^0-9]/', '', $_POST['harga'] ?? '');
        $harga      = $hargaRaw === '' ? -1 : (int) $hargaRaw;

        $gagal = function ($pesan) use ($aksi, $kode, $nama, $idKategori, $stok, $harga) {
            $_SESSION['form_produk'] = [
                'mode'        => $aksi === 'tambah' ? 'tambah' : 'edit',
                'kode_produk' => $kode,
                'nama_produk' => $nama,
                'id_kategori' => $idKategori,
                'stok'        => max(0, $stok),
                'harga'       => max(0, $harga),
            ];
            flash('error', $pesan);
            redirect(hal('admin_produk'));
        };

        if (!preg_match('/^[A-Z]{3}-[0-9]{3}$/', $kode) || $nama === '' || mb_strlen($nama) > 100 || $idKategori <= 0 || $stok < 0 || $harga <= 0) {
            $gagal('Format Tidak Sesuai');
        }

        // Validasi unggahan gambar (JPG/PNG maks 2 MB sesuai SDD Tabel 2.2)
        $gambarPath = null;
        if (!empty($_FILES['gambar']['name']) && ($_FILES['gambar']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK || $_FILES['gambar']['size'] > 2 * 1024 * 1024) {
                $gagal('Format Tidak Sesuai (gambar JPG/PNG maksimal 2 MB).');
            }
            $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
                $gagal('Format Tidak Sesuai (gambar harus JPG atau PNG).');
            }
            $dir = BASE_PATH . '/assets/images/';
            $safe = preg_replace('/[^a-zA-Z0-9_\-.]/', '_', basename($_FILES['gambar']['name']));
            $namaFile = time() . '_' . $safe;
            if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $dir . $namaFile)) {
                $gagal('Gagal mengunggah gambar produk.');
            }
            $gambarPath = 'assets/images/' . $namaFile;
        }

        $db = new KoneksiDatabase();
        if ($aksi === 'tambah') {
            if ($db->eksekusiQuerySelect("SELECT 1 FROM produk WHERE kode_produk = ?", [$kode])) {
                $db->tutupKoneksi();
                $gagal("ID Produk {$kode} sudah digunakan.");
            }
            $gambarFinal = $gambarPath ?: 'assets/images/Lomo LC-A.png';
            $db->eksekusiQueryUpdate(
                "INSERT INTO produk (kode_produk, nama_produk, id_kategori, stok, harga, gambar) VALUES (?, ?, ?, ?, ?, ?)",
                [$kode, $nama, $idKategori, $stok, $harga, $gambarFinal]
            );
            $db->tutupKoneksi();
            flash('success', "Produk {$kode} berhasil ditambahkan.");
            redirect(hal('admin_produk'));
        }

        // Update produk (SDD SEQ-002)
        $lama = $db->eksekusiQuerySelect("SELECT gambar FROM produk WHERE kode_produk = ? LIMIT 1", [$kode]);
        if (!$lama) {
            $db->tutupKoneksi();
            $gagal('Produk tidak ditemukan.');
        }
        $gambarFinal = $gambarPath ?: $lama[0]['gambar'];
        $db->eksekusiQueryUpdate(
            "UPDATE produk SET nama_produk = ?, id_kategori = ?, stok = ?, harga = ?, gambar = ? WHERE kode_produk = ?",
            [$nama, $idKategori, $stok, $harga, $gambarFinal, $kode]
        );
        $db->tutupKoneksi();
        flash('success', 'Produk berhasil di update');
        redirect(hal('admin_produk'));
    }

    private function statistik(KoneksiDatabase $db) {
        return $db->eksekusiQuerySelect(
            "SELECT COUNT(*) AS total, COUNT(DISTINCT id_kategori) AS tipe, COALESCE(SUM(harga * stok), 0) AS nilai FROM produk"
        )[0];
    }

    private function kodeBerikutnya(KoneksiDatabase $db) {
        $r = $db->eksekusiQuerySelect(
            "SELECT MAX(CAST(SUBSTRING(kode_produk, 5) AS UNSIGNED)) AS n FROM produk WHERE kode_produk LIKE 'LOM-%'"
        );
        return sprintf('LOM-%03d', ((int) ($r[0]['n'] ?? 0)) + 1);
    }
}
