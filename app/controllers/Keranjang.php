<?php
// app/controllers/Keranjang.php — Keranjang Belanja (SDD ACT-003, UI-007)

class Keranjang {
    public function tampilkan() {
        require_customer();
        $idCust = (int) $_SESSION['customer'];

        $db = new KoneksiDatabase();
        $items = $db->eksekusiQuerySelect(
            "SELECT t.kode_produk, t.jumlah, t.dipilih, p.nama_produk, p.gambar, p.harga, p.stok, k.nama_kategori
             FROM temp t
             JOIN produk p ON p.kode_produk = t.kode_produk
             JOIN kategori k ON k.id_kategori = p.id_kategori
             WHERE t.kode_customer = ?
             ORDER BY t.kode_produk ASC",
            [$idCust]
        );
        $minOngkir = (int) ($db->eksekusiQuerySelect("SELECT MIN(tarif) AS t FROM metode_pengiriman")[0]['t'] ?? 18000);
        $db->tutupKoneksi();

        $totalTerpilih = 0;
        $jumlahTerpilih = 0;
        foreach ($items as $it) {
            if ((int) $it['dipilih'] === 1) {
                $jumlahTerpilih++;
                $totalTerpilih += (int) $it['harga'] * (int) $it['jumlah'];
            }
        }

        render('customer', 'customer/keranjang', [
            'title'          => 'Keranjang Belanja',
            'active'         => 'keranjang',
            'breadcrumb'     => [['Beranda', hal('beranda')], ['Keranjang', null]],
            'items'          => $items,
            'jumlahTerpilih' => $jumlahTerpilih,
            'totalTerpilih'  => $totalTerpilih,
            'minOngkir'      => $minOngkir,
        ]);
    }

    public function proses() {
        require_customer();
        csrf_check();

        $idCust = (int) $_SESSION['customer'];
        $aksi   = $_POST['aksi'] ?? '';
        $db     = new KoneksiDatabase();

        if ($aksi === 'tambah' || $aksi === 'beli_sekarang') {
            $kode   = strtoupper(trim($_POST['kode_produk'] ?? ''));
            $jumlah = max(1, (int) ($_POST['jumlah'] ?? 1));
            $produk = $db->eksekusiQuerySelect("SELECT kode_produk, nama_produk, stok FROM produk WHERE kode_produk = ? LIMIT 1", [$kode]);

            if (!$produk || (int) $produk[0]['stok'] <= 0) {
                $db->tutupKoneksi();
                flash('error', 'Stok Habis');
                redirect(hal('beranda'));
            }

            $stok = (int) $produk[0]['stok'];
            $cek  = $db->eksekusiQuerySelect("SELECT jumlah FROM temp WHERE kode_customer = ? AND kode_produk = ?", [$idCust, $kode]);

            if ($aksi === 'beli_sekarang') {
                // Tandai hanya item ini yang dipilih untuk langsung menuju transaksi
                $db->eksekusiQueryUpdate("UPDATE temp SET dipilih = 0 WHERE kode_customer = ?", [$idCust]);
                $qty = min($stok, $jumlah);
                if ($cek) {
                    $db->eksekusiQueryUpdate("UPDATE temp SET jumlah = ?, dipilih = 1 WHERE kode_customer = ? AND kode_produk = ?", [$qty, $idCust, $kode]);
                } else {
                    $db->eksekusiQueryUpdate("INSERT INTO temp (kode_customer, kode_produk, jumlah, dipilih) VALUES (?, ?, ?, 1)", [$idCust, $kode, $qty]);
                }
                $db->tutupKoneksi();
                redirect(hal('transaksi'));
            }

            if ($cek) {
                $baru = min($stok, (int) $cek[0]['jumlah'] + $jumlah);
                $db->eksekusiQueryUpdate("UPDATE temp SET jumlah = ?, dipilih = 1 WHERE kode_customer = ? AND kode_produk = ?", [$baru, $idCust, $kode]);
            } else {
                $baru = min($stok, $jumlah);
                $db->eksekusiQueryUpdate("INSERT INTO temp (kode_customer, kode_produk, jumlah, dipilih) VALUES (?, ?, ?, 1)", [$idCust, $kode, $baru]);
            }
            $db->tutupKoneksi();
            flash('success', $produk[0]['nama_produk'] . ' ditambahkan ke keranjang.');
            redirect(hal('keranjang'));
        }

        if ($aksi === 'update') {
            $kode   = strtoupper(trim($_POST['kode_produk'] ?? ''));
            $jumlah = (int) ($_POST['jumlah'] ?? 1);
            $produk = $db->eksekusiQuerySelect("SELECT stok FROM produk WHERE kode_produk = ?", [$kode]);
            $max    = $produk ? max(1, (int) $produk[0]['stok']) : 1;
            $jumlah = max(1, min($max, $jumlah));
            $db->eksekusiQueryUpdate("UPDATE temp SET jumlah = ? WHERE kode_customer = ? AND kode_produk = ?", [$jumlah, $idCust, $kode]);
            $db->tutupKoneksi();
            redirect(hal('keranjang'));
        }

        if ($aksi === 'hapus') {
            $kode = strtoupper(trim($_POST['kode_produk'] ?? ''));
            $db->eksekusiQueryUpdate("DELETE FROM temp WHERE kode_customer = ? AND kode_produk = ?", [$idCust, $kode]);
            $db->tutupKoneksi();
            flash('success', 'Produk dihapus dari keranjang.');
            redirect(hal('keranjang'));
        }

        if ($aksi === 'hapus_terpilih') {
            $pilih = $_POST['pilih'] ?? [];
            if (is_array($pilih) && $pilih) {
                $ph = implode(',', array_fill(0, count($pilih), '?'));
                $db->eksekusiQueryUpdate(
                    "DELETE FROM temp WHERE kode_customer = ? AND kode_produk IN ($ph)",
                    array_merge([$idCust], array_values($pilih))
                );
                flash('success', 'Produk terpilih dihapus dari keranjang.');
            }
            $db->tutupKoneksi();
            redirect(hal('keranjang'));
        }

        if ($aksi === 'checkout') {
            $pilih = $_POST['pilih'] ?? [];
            if (!is_array($pilih) || !$pilih) {
                $db->tutupKoneksi();
                flash('error', 'Pilih minimal satu produk untuk melanjutkan transaksi.');
                redirect(hal('keranjang'));
            }
            $db->eksekusiQueryUpdate("UPDATE temp SET dipilih = 0 WHERE kode_customer = ?", [$idCust]);
            $ph = implode(',', array_fill(0, count($pilih), '?'));
            $db->eksekusiQueryUpdate(
                "UPDATE temp SET dipilih = 1 WHERE kode_customer = ? AND kode_produk IN ($ph)",
                array_merge([$idCust], array_values($pilih))
            );
            $db->tutupKoneksi();
            redirect(hal('transaksi'));
        }

        $db->tutupKoneksi();
        redirect(hal('keranjang'));
    }
}
