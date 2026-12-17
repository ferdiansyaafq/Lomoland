
DROP DATABASE IF EXISTS db_lomo;
CREATE DATABASE db_lomo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_lomo;

CREATE TABLE `user` (
  id_user  INT          NOT NULL AUTO_INCREMENT,
  `user`   VARCHAR(50)  NOT NULL,
  password VARCHAR(255) NOT NULL,
  PRIMARY KEY (id_user),
  UNIQUE KEY uq_user (`user`)
) ENGINE=InnoDB;

CREATE TABLE kategori (
  id_kategori   INT         NOT NULL AUTO_INCREMENT,
  nama_kategori VARCHAR(50) NOT NULL,
  PRIMARY KEY (id_kategori),
  UNIQUE KEY uq_kategori_nama (nama_kategori)
) ENGINE=InnoDB;

CREATE TABLE produk (
  kode_produk VARCHAR(10)  NOT NULL,
  nama_produk VARCHAR(100) NOT NULL,
  id_kategori INT          NOT NULL,
  stok        INT          NOT NULL DEFAULT 0,
  harga       INT          NOT NULL,
  gambar      VARCHAR(255) NOT NULL,
  PRIMARY KEY (kode_produk),
  CONSTRAINT fk_produk_kategori FOREIGN KEY (id_kategori)
    REFERENCES kategori (id_kategori) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE customer (
  kode_customer     INT          NOT NULL AUTO_INCREMENT,
  nama_lengkap      VARCHAR(100) NOT NULL,
  email             VARCHAR(100) NOT NULL,
  telepon           VARCHAR(20)  NOT NULL,
  password          VARCHAR(255) NOT NULL,
  tanggal_lahir     DATE         NULL,
  jenis_kelamin     ENUM('Laki-laki','Perempuan') NULL,
  foto_profil       VARCHAR(255) NULL,
  email_terverifikasi TINYINT(1) NOT NULL DEFAULT 1,
  status_akun       ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  tanggal_daftar    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (kode_customer),
  UNIQUE KEY uq_customer_email (email)
) ENGINE=InnoDB;

CREATE TABLE alamat (
  id_alamat        INT          NOT NULL AUTO_INCREMENT,
  kode_customer    INT          NOT NULL,
  label_alamat     VARCHAR(30)  NOT NULL DEFAULT 'Rumah',
  nama_penerima    VARCHAR(100) NOT NULL,
  telepon_penerima VARCHAR(20)  NOT NULL,
  alamat_lengkap   VARCHAR(255) NOT NULL,
  is_utama         TINYINT(1)   NOT NULL DEFAULT 0,
  PRIMARY KEY (id_alamat),
  CONSTRAINT fk_alamat_customer FOREIGN KEY (kode_customer)
    REFERENCES customer (kode_customer) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE temp (
  kode_customer INT         NOT NULL,
  kode_produk   VARCHAR(10) NOT NULL,
  jumlah        INT         NOT NULL DEFAULT 1,
  dipilih       TINYINT(1)  NOT NULL DEFAULT 1,
  PRIMARY KEY (kode_customer, kode_produk),
  CONSTRAINT fk_temp_customer FOREIGN KEY (kode_customer)
    REFERENCES customer (kode_customer) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_temp_produk FOREIGN KEY (kode_produk)
    REFERENCES produk (kode_produk) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE metode_pengiriman (
  id_metode         INT         NOT NULL AUTO_INCREMENT,
  nama_metode       VARCHAR(50) NOT NULL,
  layanan           VARCHAR(50) NOT NULL,
  tarif             INT         NOT NULL DEFAULT 0,
  estimasi_min_hari INT         NOT NULL,
  estimasi_maks_hari INT        NOT NULL,
  PRIMARY KEY (id_metode)
) ENGINE=InnoDB;

CREATE TABLE transaksi (
  kode_transaksi    VARCHAR(20)  NOT NULL,
  kode_customer     INT          NOT NULL,
  id_metode         INT          NOT NULL,
  id_alamat         INT          NULL,
  nama_penerima     VARCHAR(100) NOT NULL,
  email_penerima    VARCHAR(100) NOT NULL,
  telepon_penerima  VARCHAR(20)  NOT NULL,
  alamat_pengiriman VARCHAR(255) NOT NULL,
  tanggal_transaksi DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  subtotal          INT          NOT NULL,
  ongkir            INT          NOT NULL DEFAULT 0,
  diskon            INT          NOT NULL DEFAULT 0,
  total             INT          NOT NULL,
  status_transaksi  ENUM('Draft','Dikonfirmasi','Dikirim','Selesai') NOT NULL DEFAULT 'Dikonfirmasi',
  PRIMARY KEY (kode_transaksi),
  CONSTRAINT fk_transaksi_customer FOREIGN KEY (kode_customer)
    REFERENCES customer (kode_customer) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_transaksi_metode FOREIGN KEY (id_metode)
    REFERENCES metode_pengiriman (id_metode) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_transaksi_alamat FOREIGN KEY (id_alamat)
    REFERENCES alamat (id_alamat) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE detail_transaksi (
  kode_transaksi VARCHAR(20) NOT NULL,
  kode_produk    VARCHAR(10) NOT NULL,
  jumlah         INT         NOT NULL CHECK (jumlah >= 1),
  harga_satuan   INT         NOT NULL,
  PRIMARY KEY (kode_transaksi, kode_produk),
  CONSTRAINT fk_detail_transaksi FOREIGN KEY (kode_transaksi)
    REFERENCES transaksi (kode_transaksi) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_detail_produk FOREIGN KEY (kode_produk)
    REFERENCES produk (kode_produk) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO `user` (`user`, password) VALUES
  ('admin@lomoland.co.id', '$2y$12$TMEXSnsOe4B.fjCh3jqppe6sYwL01KSJ72pbAc4itCLMCmRu.lTYC');

INSERT INTO kategori (nama_kategori) VALUES
  ('Analog Compact'),
  ('Medium Format'),
  ('Compact'),
  ('Roll Film 35mm'),
  ('Lensa 55mm');

INSERT INTO produk (kode_produk, nama_produk, id_kategori, stok, harga, gambar) VALUES
  ('LOM-001', 'Kamera Film Klasik',  1, 12, 3500000, 'assets/images/Lomo LC-A.png'),
  ('LOM-002', 'Kamera Dua Lensa',    2,  0, 8500000, 'assets/images/Lomo Medium Format Package.png'),
  ('LOM-003', 'Kamera Saku Retro',   3,  2, 4750000, 'assets/images/Lomo LC-A+ 35mm Analog Camera.png'),
  ('LOM-004', 'Film Warna 35mm',     4, 24,  185000, 'assets/images/Lomography Color ''92.png'),
  ('LOM-005', 'Lensa Kamera 55mm',   5,  8, 2250000, 'assets/images/Lensa manual 55mm.png'),
  ('LOM-006', 'Kamera Film Saku',    1,  5, 6900000, 'assets/images/Lomo MC-A 35mm.png'),
  ('LOM-007', 'Film Kodak Portra 400', 4, 15, 210000, 'assets/images/Film Kodak Portra 400.jpg'),
  ('LOM-008', 'Kamera Olympus Mju I',  3,  6, 3200000, 'assets/images/Kamera Olympus Mju I.jpg');

INSERT INTO metode_pengiriman (nama_metode, layanan, tarif, estimasi_min_hari, estimasi_maks_hari) VALUES
  ('JNE Express', 'Normal',                20000, 4, 6),
  ('Reguler',     'Reguler Service (REG)', 18000, 7, 10),
  ('JNT Kargo',   'Best Cargo Next Day',   22000, 2, 3);

INSERT INTO customer (nama_lengkap, email, telepon, password, tanggal_lahir, jenis_kelamin, foto_profil, email_terverifikasi, status_akun, tanggal_daftar) VALUES
  ('Ferdiansyah', 'ferdiansyaafq@gmail.com', '081288219034',
   '$2y$12$TMEXSnsOe4B.fjCh3jqppe6sYwL01KSJ72pbAc4itCLMCmRu.lTYC',
   '2008-06-07', 'Laki-laki', NULL, 1, 'Aktif', '2021-01-15 10:00:00');

INSERT INTO alamat (kode_customer, label_alamat, nama_penerima, telepon_penerima, alamat_lengkap, is_utama) VALUES
  (1, 'Rumah', 'Ferdiansyah', '081288219034', 'Jl. Masjid Nurul Huda No. 120, Karang Joang, Balikpapan Utara, Kalimantan Timur 76127', 1);