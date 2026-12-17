<?php
// app/controllers/Transaksi.php — Formulir Transaksi & Konfirmasi Pesanan (SDD ACT-003, SEQ-003, UI-008)

class Transaksi {
    public function tampilkan() {
        require_customer();
        $idCust = (int) $_SESSION['customer'];

        $db = new KoneksiDatabase();
        $customer = $db->eksekusiQuerySelect("SELECT * FROM customer WHERE kode_customer = ? LIMIT 1", [$idCust])[0] ?? [];
        $alamatUtama = $db->eksekusiQuerySelect(
            "SELECT * FROM alamat WHERE kode_customer = ? ORDER BY is_utama DESC, id_alamat ASC LIMIT 1",
            [$idCust]
        )[0] ?? null;
        $metodeList = $db->eksekusiQuerySelect("SELECT * FROM metode_pengiriman ORDER BY id_metode ASC");

        $items = $db->eksekusiQuerySelect(
            "SELECT t.kode_produk, t.jumlah, p.nama_produk, p.gambar, p.harga, p.stok, k.nama_kategori
             FROM temp t
             JOIN produk p ON p.kode_produk = t.kode_produk
             JOIN kategori k ON k.id_kategori = p.id_kategori
             WHERE t.kode_customer = ? AND t.dipilih = 1
             ORDER BY t.kode_produk ASC",
            [$idCust]
        );

        // Jika tidak ada yang ditandai dipilih, ambil seluruh item temp
        if (!$items) {
            $items = $db->eksekusiQuerySelect(
                "SELECT t.kode_produk, t.jumlah, p.nama_produk, p.gambar, p.harga, p.stok, k.nama_kategori
                 FROM temp t
                 JOIN produk p ON p.kode_produk = t.kode_produk
                 JOIN kategori k ON k.id_kategori = p.id_kategori
                 WHERE t.kode_customer = ?
                 ORDER BY t.kode_produk ASC",
                [$idCust]
            );
        }

        $subtotal = 0;
        foreach ($items as $it) {
            $subtotal += (int) $it['harga'] * (int) $it['jumlah'];
        }

        $defaultMetode = $metodeList[count($metodeList) - 1]['id_metode'] ?? ($metodeList[0]['id_metode'] ?? 1);
        $form = [
            'nama_penerima'     => $alamatUtama['nama_penerima'] ?? ($customer['nama_lengkap'] ?? ''),
            'email_penerima'    => $customer['email'] ?? '',
            'telepon_penerima'  => $alamatUtama['telepon_penerima'] ?? ($customer['telepon'] ?? ''),
            'alamat_pengiriman' => $alamatUtama['alamat_lengkap'] ?? '',
            'id_alamat'         => $alamatUtama['id_alamat'] ?? null,
            'id_metode'         => (int) $defaultMetode,
        ];
        $error = '';

        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            csrf_check();
            $form['nama_penerima']     = trim($_POST['nama_penerima'] ?? '');
            $form['email_penerima']    = trim($_POST['email_penerima'] ?? '');
            $form['telepon_penerima']  = preg_replace('/[^0-9+]/', '', $_POST['telepon_penerima'] ?? '');
            $form['alamat_pengiriman'] = trim($_POST['alamat_pengiriman'] ?? '');
            $form['id_metode']         = (int) ($_POST['id_metode'] ?? 0);

            $metode = null;
            foreach ($metodeList as $m) {
                if ((int) $m['id_metode'] === $form['id_metode']) {
                    $metode = $m;
                    break;
                }
            }

            if (!$items || $form['nama_penerima'] === '' || !filter_var($form['email_penerima'], FILTER_VALIDATE_EMAIL)
                || $form['telepon_penerima'] === '' || $form['alamat_pengiriman'] === '' || !$metode) {
                $error = 'Isi Formulir Tidak Sesuai';
            } else {
                // Cek kecukupan stok
                $stokCukup = true;
                foreach ($items as $it) {
                    if ((int) $it['stok'] < (int) $it['jumlah']) {
                        $stokCukup = false;
                        break;
                    }
                }
                if (!$stokCukup) {
                    $error = 'Stok Habis untuk salah satu produk yang dipilih.';
                } else {
                    $kodeTrx = $this->memasukkanTransaksi($db, $idCust, $form, $metode, $items, $subtotal);
                    $db->tutupKoneksi();
                    flash('success', 'Pesanan Berhasil Dibuat');
                    redirect(hal('transaksi', ['detail' => $kodeTrx]));
                }
            }
        }

        // Cek apakah menampilkan detail konfirmasi transaksi atau riwayat
        $detailTrx = null;
        $detailItems = [];
        if (!empty($_GET['detail'])) {
            $kd = trim($_GET['detail']);
            $hdr = $db->eksekusiQuerySelect(
                "SELECT t.*, m.nama_metode, m.layanan
                 FROM transaksi t
                 JOIN metode_pengiriman m ON m.id_metode = t.id_metode
                 WHERE t.kode_transaksi = ? AND t.kode_customer = ? LIMIT 1",
                [$kd, $idCust]
            );
            if ($hdr) {
                $detailTrx = $hdr[0];
                $detailItems = $db->eksekusiQuerySelect(
                    "SELECT d.*, p.nama_produk, p.gambar, k.nama_kategori
                     FROM detail_transaksi d
                     JOIN produk p ON p.kode_produk = d.kode_produk
                     JOIN kategori k ON k.id_kategori = p.id_kategori
                     WHERE d.kode_transaksi = ?",
                    [$kd]
                );
            }
        }

        $riwayat = $db->eksekusiQuerySelect(
            "SELECT t.*, m.nama_metode,
                    (SELECT SUM(d.jumlah) FROM detail_transaksi d WHERE d.kode_transaksi = t.kode_transaksi) AS total_item
             FROM transaksi t
             JOIN metode_pengiriman m ON m.id_metode = t.id_metode
             WHERE t.kode_customer = ?
             ORDER BY t.tanggal_transaksi DESC",
            [$idCust]
        );
        $db->tutupKoneksi();

        $draftCode = '#TRX-DRAFT-' . str_pad((string) ((crc32('c' . $idCust) % 90000) + 10000), 5, '0', STR_PAD_LEFT);

        render('customer', 'customer/transaksi', [
            'title'       => 'Transaksi',
            'active'      => 'transaksi',
            'breadcrumb'  => [['Beranda', hal('beranda')], ['Keranjang', hal('keranjang')], ['Transaksi', null]],
            'items'       => $items,
            'subtotal'    => $subtotal,
            'metodeList'  => $metodeList,
            'form'        => $form,
            'error'       => $error,
            'draftCode'   => $draftCode,
            'detailTrx'   => $detailTrx,
            'detailItems' => $detailItems,
            'riwayat'     => $riwayat,
        ]);
    }

    private function memasukkanTransaksi(KoneksiDatabase $db, $idCust, array $form, array $metode, array $items, $subtotal) {
        $db->conn->begin_transaction();
        try {
            $kodeTrx = 'TRX-' . str_pad((string) random_int(10000, 99999), 5, '0', STR_PAD_LEFT);
            while ($db->eksekusiQuerySelect("SELECT 1 FROM transaksi WHERE kode_transaksi = ?", [$kodeTrx])) {
                $kodeTrx = 'TRX-' . str_pad((string) random_int(10000, 99999), 5, '0', STR_PAD_LEFT);
            }

            $ongkir = (int) $metode['tarif'];
            $diskon = 0;
            $total  = $subtotal + $ongkir - $diskon;

            $db->eksekusiQueryUpdate(
                "INSERT INTO transaksi
                 (kode_transaksi, kode_customer, id_metode, id_alamat, nama_penerima, email_penerima,
                  telepon_penerima, alamat_pengiriman, subtotal, ongkir, diskon, total, status_transaksi)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Dikonfirmasi')",
                [
                    $kodeTrx, $idCust, (int) $metode['id_metode'], $form['id_alamat'],
                    $form['nama_penerima'], $form['email_penerima'], $form['telepon_penerima'],
                    $form['alamat_pengiriman'], $subtotal, $ongkir, $diskon, $total
                ]
            );

            $kodeHapus = [];
            foreach ($items as $it) {
                $db->eksekusiQueryUpdate(
                    "INSERT INTO detail_transaksi (kode_transaksi, kode_produk, jumlah, harga_satuan) VALUES (?, ?, ?, ?)",
                    [$kodeTrx, $it['kode_produk'], (int) $it['jumlah'], (int) $it['harga']]
                );
                $db->eksekusiQueryUpdate(
                    "UPDATE produk SET stok = GREATEST(0, stok - ?) WHERE kode_produk = ?",
                    [(int) $it['jumlah'], $it['kode_produk']]
                );
                $kodeHapus[] = $it['kode_produk'];
            }

            $ph = implode(',', array_fill(0, count($kodeHapus), '?'));
            $db->eksekusiQueryUpdate(
                "DELETE FROM temp WHERE kode_customer = ? AND kode_produk IN ($ph)",
                array_merge([$idCust], $kodeHapus)
            );

            $db->conn->commit();
            return $kodeTrx;
        } catch (Throwable $e) {
            $db->conn->rollback();
            throw $e;
        }
    }
}
