<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
date_default_timezone_set('Asia/Jakarta');

define('BASE_PATH', realpath(__DIR__ . '/..'));
if (!defined('BASE_URL')) {
    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
    $base = '';
    if ($docRoot && stripos(BASE_PATH, $docRoot) === 0) {
        $base = str_replace('\\', '/', substr(BASE_PATH, strlen($docRoot)));
    }
    define('BASE_URL', rtrim($base, '/'));
}

class KoneksiDatabase {
    public $conn;
    private $host     = 'localhost';
    private $user     = 'root';
    private $password = '';
    private $database = 'db_lomo';

    public function __construct() {
        $this->membukaKoneksi();
    }

    public function membukaKoneksi() {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conn = new mysqli($this->host, $this->user, $this->password, $this->database);
            $this->conn->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            die("Koneksi database gagal. Pastikan MySQL aktif dan database 'db_lomo' sudah di-import. (" . $e->getMessage() . ")");
        }
        return $this->conn;
    }

    public function eksekusiQuerySelect($sql, array $params = []) {
        $stmt = $this->prepare($sql, $params);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();
        return $data;
    }

    public function eksekusiQueryUpdate($sql, array $params = []) {
        $stmt = $this->prepare($sql, $params);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $affected;
    }

    public function lastId() {
        return $this->conn->insert_id;
    }

    public function tutupKoneksi() {
        if ($this->conn) {
            $this->conn->close();
            $this->conn = null;
        }
    }

    private function prepare($sql, array $params) {
        $stmt = $this->conn->prepare($sql);
        if ($params) {
            $types = '';
            foreach ($params as $p) {
                $types .= is_int($p) ? 'i' : (is_float($p) ? 'd' : 's');
            }
            $stmt->bind_param($types, ...$params);
        }
        return $stmt;
    }
}

function e($v) {
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function url($path = '') {
    return BASE_URL . '/' . ltrim($path, '/');
}

function hal($nama, array $query = []) {
    $q = array_merge(['hal' => $nama], $query);
    return url('index.php?' . http_build_query($q));
}

function asset($path) {
    $full = BASE_PATH . '/' . ltrim($path, '/');
    $ver  = is_file($full) ? '?v=' . filemtime($full) : '';
    return url($path) . $ver;
}

function redirect($target) {
    header('Location: ' . $target);
    exit;
}

function rupiah($angka, $spasi = true) {
    return 'Rp' . ($spasi ? ' ' : '') . number_format((int) $angka, 0, ',', '.');
}

function tanggal_indo($timestamp = null, $hari = true) {
    $ts = $timestamp ?? time();
    $namaHari  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $namaBulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $teks = date('j', $ts) . ' ' . $namaBulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    return $hari ? $namaHari[(int) date('w', $ts)] . ', ' . $teks : $teks;
}

function kode_kategori($id) {
    return sprintf('CAT-%02d', (int) $id);
}

function inisial($nama) {
    $kata = preg_split('/\s+/', trim((string) $nama), -1, PREG_SPLIT_NO_EMPTY);
    if (!$kata) return 'U';
    if (count($kata) === 1) {
        return strtoupper(substr($kata[0], 0, 1) . substr($kata[0], -1));
    }
    return strtoupper(substr($kata[0], 0, 1) . substr($kata[1], 0, 1));
}

// ---------- Flash Message ----------
function flash($tipe, $pesan) {
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function ambil_flash() {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

// ---------- CSRF ----------
function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check() {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !hash_equals(csrf_token(), $_POST['csrf'] ?? '')) {
        http_response_code(419);
        die('Sesi formulir tidak valid. Silakan muat ulang halaman.');
    }
}

function require_admin() {
    if (empty($_SESSION['user'])) {
        flash('error', 'Silakan masuk sebagai administrator terlebih dahulu.');
        redirect(hal('login'));
    }
}

function require_customer() {
    if (empty($_SESSION['customer'])) {
        flash('error', 'Silakan masuk atau daftar akun terlebih dahulu.');
        redirect(hal('login'));
    }
}

function cart_count() {
    if (empty($_SESSION['customer'])) return 0;
    $db = new KoneksiDatabase();
    $r = $db->eksekusiQuerySelect("SELECT COUNT(*) AS n FROM temp WHERE kode_customer = ?", [(int) $_SESSION['customer']]);
    $db->tutupKoneksi();
    return (int) ($r[0]['n'] ?? 0);
}

function render($layout, $view, array $data = []) {
    extract($data, EXTR_SKIP);
    $viewFile = BASE_PATH . '/views/' . ltrim($view, '/') . '.php';
    ob_start();
    require $viewFile;
    $content = ob_get_clean();
    require BASE_PATH . '/views/layouts/' . $layout . '.php';
}

function icon($nama, $size = 18, $class = '') {
    $p = [
        'camera'        => '<path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/>',
        'store'         => '<path d="M3 9l1.5-5h15L21 9"/><path d="M3 9h18v2a3 3 0 0 1-6 0 3 3 0 0 1-6 0 3 3 0 0 1-6 0V9z"/><path d="M5 13v7h14v-7"/><path d="M10 20v-4h4v4"/>',
        'cart'          => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.7 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L21 7H6"/>',
        'receipt'       => '<path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2z"/><path d="M9 8h6M9 12h6M9 16h4"/>',
        'user'          => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'user-plus'     => '<circle cx="10" cy="8" r="4"/><path d="M2 21a8 8 0 0 1 13-6.2"/><path d="M19 15v6M16 18h6"/>',
        'logout'        => '<path d="M15 4h4a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1h-4"/><path d="M10 17l-5-5 5-5"/><path d="M5 12h11"/>',
        'calendar'      => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
        'chevron-right' => '<path d="M9 6l6 6-6 6"/>',
        'chevron-left'  => '<path d="M15 6l-6 6 6 6"/>',
        'chevron-down'  => '<path d="M6 9l6 6 6-6"/>',
        'arrow-right'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'at'            => '<circle cx="12" cy="12" r="4"/><path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-4 8"/>',
        'mail'          => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
        'phone'         => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
        'lock'          => '<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/><circle cx="12" cy="16" r="1"/>',
        'eye'           => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'eye-off'       => '<path d="M3 3l18 18"/><path d="M10.6 5.1A9.8 9.8 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-3.2 4.1M6.6 6.6A17 17 0 0 0 2 12s3.5 7 10 7a9.7 9.7 0 0 0 5.4-1.6"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>',
        'map-pin'       => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        'trash'         => '<path d="M4 7h16M10 11v6M14 11v6"/><path d="M6 7l1 13h10l1-13"/><path d="M9 7V4h6v3"/>',
        'edit'          => '<path d="M4 20h4L19 9l-4-4L4 16v4z"/><path d="M14 6l4 4"/>',
        'plus'          => '<path d="M12 5v14M5 12h14"/>',
        'minus'         => '<path d="M5 12h14"/>',
        'x'             => '<path d="M6 6l12 12M18 6L6 18"/>',
        'check'         => '<path d="M5 12l5 5 9-10"/>',
        'check-circle'  => '<circle cx="12" cy="12" r="9"/><path d="M8 12l3 3 5-6"/>',
        'truck'         => '<path d="M2 6h11v10H2zM13 9h4l4 4v3h-8"/><circle cx="6" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
        'bag'           => '<path d="M6 7h12l1 14H5L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/>',
        'save'          => '<path d="M5 3h11l5 5v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/><path d="M7 3v5h8V3M7 21v-7h10v7"/>',
        'box'           => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M9 13h6"/>',
        'copy-plus'     => '<rect x="8" y="8" width="13" height="13" rx="2"/><path d="M16 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h3"/><path d="M14.5 11.5v6M11.5 14.5h6"/>',
        'search'        => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
        'image'         => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 9"/>',
        'menu'          => '<path d="M4 6h16M4 12h16M4 18h16"/>',
    ];
    $inner = $p[$nama] ?? '';
    return '<svg class="ic ' . e($class) . '" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $inner . '</svg>';
}
