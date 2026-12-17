<?php
// app/controllers/Katalog.php — Beranda / Katalog Produk & Detail Produk (SDD UI-005, UI-006)

class Katalog {
    public function tampilkan() {
        require_customer();
        $filterKat = (int) ($_GET['kategori'] ?? 0);
        $cari      = trim($_GET['q'] ?? '');

        $db = new KoneksiDatabase();
        $where  = [];
        $params = [];
        if ($filterKat > 0) {
            $where[]  = "p.id_kategori = ?";
            $params[] = $filterKat;
        }
        if ($cari !== '') {
            $where[]  = "(p.nama_produk LIKE ? OR p.kode_produk LIKE ? OR k.nama_kategori LIKE ?)";
            $like = '%' . $cari . '%';
            array_push($params, $like, $like, $like);
        }
        $sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $produk = $db->eksekusiQuerySelect(
            "SELECT p.*, k.nama_kategori
             FROM produk p
             JOIN kategori k ON k.id_kategori = p.id_kategori
             $sqlWhere
             ORDER BY p.kode_produk ASC",
            $params
        );
        $kategori = $db->eksekusiQuerySelect("SELECT * FROM kategori ORDER BY id_kategori ASC");
        $db->tutupKoneksi();

        render('customer', 'customer/beranda', [
            'title'      => 'Katalog Produk',
            'active'     => 'beranda',
            'breadcrumb' => ['Beranda'],
            'produk'     => $produk,
            'kategori'   => $kategori,
            'filterKat'  => $filterKat,
            'cari'       => $cari,
        ]);
    }
}
