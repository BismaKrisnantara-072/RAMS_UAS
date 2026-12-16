<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'path' => '/',
    ]);
    session_start();
}

const KATEGORI_SUBKATEGORI = [
    'akademik' => [
        'Kompetisi pemrograman',
        'Karya tulis ilmiah',
        'Olimpiade',
        'Desain UI/UX',
        'Penghargaan makalah terbaik',
        'Inovasi',
    ],
    'nonakademik' => [
        'Olahraga',
        'Seni dan budaya',
        'Kewirausahaan',
        'Kepemimpinan',
        'Minat dan bakat',
    ],
];

const TINGKAT_LABEL = [
    'institusi' => 'Institusi',
    'kabupaten_kota' => 'Kabupaten/Kota',
    'provinsi' => 'Provinsi',
    'nasional' => 'Nasional',
    'internasional' => 'Internasional',
];

const STATUS_LABEL = [
    'terkirim' => 'Terkirim',
    'tolak' => 'Tolak',
    'terbit' => 'Terbit',
];

const MEDIA_LABEL = [
    'instagram' => 'Instagram',
    'situs_web' => 'Situs Web',
    'facebook' => 'Facebook',
    'lainnya' => 'Lainnya',
];

/**
 * Mengembalikan URL relatif yang aman untuk root maupun subdirektori (mahasiswa, media, aksi).
 */
function rurl(string $path = ''): string
{
    $dir = basename(dirname($_SERVER['SCRIPT_FILENAME'] ?? ''));
    $prefix = in_array($dir, ['mahasiswa', 'media', 'aksi'], true) ? '../' : '';
    return $prefix . ltrim($path, '/');
}

function alihkan(string $path): never
{
    header('Location: ' . rurl($path));
    exit;
}

function e(?string $nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function wajib_csrf(string $redirect = 'index.php'): void
{
    $token = (string) ($_POST['csrf_token'] ?? '');
    if ($token === '' || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        set_flash('error', 'Sesi formulir tidak valid atau kedaluwarsa. Silakan ulangi.');
        alihkan($redirect);
    }
}

function set_flash(string $tipe, string $pesan): void
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function ambil_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function sambung_basis_data(): mysqli
{
    static $koneksi = null;
    if ($koneksi instanceof mysqli) {
        return $koneksi;
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $is_lokal = PHP_OS_FAMILY === 'Windows';
    $host = getenv('RAMS_DB_HOST') ?: ($is_lokal ? '127.0.0.1' : 'localhost');
    $user = getenv('RAMS_DB_USER') ?: ($is_lokal ? 'root' : 'sites');
    $pass = getenv('RAMS_DB_PASS');
    if ($pass === false) {
        $pass = $is_lokal ? '' : 'SN2etEPaTGBj1hT0iFNGe5G0R';
    }
    $name = getenv('RAMS_DB_NAME') ?: ($is_lokal ? 'rams' : 'rams_3_dps');
    $port = (int) (getenv('RAMS_DB_PORT') ?: 3306);

    $kandidat_host = ($host === 'localhost') ? ['localhost', '127.0.0.1'] : [$host];
    $galat_akhir = '';
    foreach ($kandidat_host as $h) {
        try {
            $koneksi = new mysqli($h, $user, $pass, $name, $port);
            $koneksi->set_charset('utf8mb4');
            return $koneksi;
        } catch (mysqli_sql_exception $ex) {
            $galat_akhir = $ex->getMessage();
            error_log('RAMS DB connection error (' . $h . '): ' . $galat_akhir);
        }
    }

    http_response_code(500);
    exit('<!DOCTYPE html><html lang="id"><meta charset="UTF-8"><title>Gangguan Koneksi Basis Data</title><body style="font-family:sans-serif;padding:32px;max-width:560px;margin:auto;"><h1>Koneksi Basis Data Gagal</h1><p>Pastikan layanan MySQL berjalan dan basis data <code>' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '</code> sudah diimpor dari <code>basis_data/rams.sql</code>.</p><p style="color:#666;font-size:13px;">Detail: <code>' . htmlspecialchars($galat_akhir, ENT_QUOTES, 'UTF-8') . '</code></p></body></html>');
}

function db_query(mysqli $db, string $sql, string $types = '', array $params = []): mysqli_stmt
{
    $stmt = $db->prepare($sql);
    if ($types !== '' && $params !== []) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    return $stmt;
}

function db_all(mysqli $db, string $sql, string $types = '', array $params = []): array
{
    $stmt = db_query($db, $sql, $types, $params);
    $res = $stmt->get_result();
    $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();
    return $rows;
}

function db_one(mysqli $db, string $sql, string $types = '', array $params = []): ?array
{
    $rows = db_all($db, $sql, $types, $params);
    return $rows[0] ?? null;
}

function url_http_valid(string $url): bool
{
    if (strlen($url) > 500 || filter_var($url, FILTER_VALIDATE_URL) === false) {
        return false;
    }
    $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
    return in_array($scheme, ['http', 'https'], true);
}

function tanggal_valid(string $tanggal): bool
{
    $dt = DateTime::createFromFormat('Y-m-d', $tanggal);
    return $dt !== false && $dt->format('Y-m-d') === $tanggal;
}

function format_tanggal_id(?string $tgl): string
{
    if (!$tgl) {
        return '-';
    }
    $ts = strtotime($tgl);
    if ($ts === false) {
        return $tgl;
    }
    $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    return (int) date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}

function format_waktu_id(?string $dt): string
{
    if (!$dt) {
        return '-';
    }
    $ts = strtotime($dt);
    if ($ts === false) {
        return $dt;
    }
    return format_tanggal_id($dt) . ', ' . date('H:i', $ts);
}

function inisial_nama(string $nama): string
{
    $parts = preg_split('/\s+/', trim($nama), -1, PREG_SPLIT_NO_EMPTY);
    if (!$parts) {
        return 'U';
    }
    if (count($parts) === 1) {
        return strtoupper(substr($parts[0], 0, 2));
    }
    return strtoupper(substr($parts[0], 0, 1) . substr($parts[count($parts) - 1], 0, 1));
}

function validasi_pengajuan_input(array $in): array
{
    $data = [
        'judul' => trim((string) ($in['judul'] ?? '')),
        'kategori' => trim((string) ($in['kategori'] ?? '')),
        'subkategori' => trim((string) ($in['subkategori'] ?? '')),
        'nama_kegiatan' => trim((string) ($in['nama_kegiatan'] ?? '')),
        'penyelenggara' => trim((string) ($in['penyelenggara'] ?? '')),
        'tanggal_kegiatan' => trim((string) ($in['tanggal_kegiatan'] ?? '')),
        'lokasi' => trim((string) ($in['lokasi'] ?? '')),
        'tingkat_kegiatan' => trim((string) ($in['tingkat_kegiatan'] ?? '')),
        'capaian' => trim((string) ($in['capaian'] ?? '')),
        'deskripsi' => trim((string) ($in['deskripsi'] ?? '')),
        'tautan_bukti' => trim((string) ($in['tautan_bukti'] ?? '')),
    ];

    $galat = [];
    if ($data['judul'] === '' || strlen($data['judul']) > 255) {
        $galat['judul'] = 'Judul prestasi wajib diisi (maksimal 255 karakter).';
    }
    if (!array_key_exists($data['kategori'], KATEGORI_SUBKATEGORI)) {
        $galat['kategori'] = 'Pilih kategori akademik atau nonakademik.';
    } elseif (!in_array($data['subkategori'], KATEGORI_SUBKATEGORI[$data['kategori']], true)) {
        $galat['subkategori'] = 'Subkategori tidak cocok dengan kategori yang dipilih.';
    }
    if ($data['nama_kegiatan'] === '' || strlen($data['nama_kegiatan']) > 255) {
        $galat['nama_kegiatan'] = 'Nama kegiatan wajib diisi.';
    }
    if ($data['penyelenggara'] === '' || strlen($data['penyelenggara']) > 150) {
        $galat['penyelenggara'] = 'Penyelenggara wajib diisi.';
    }
    if (!tanggal_valid($data['tanggal_kegiatan'])) {
        $galat['tanggal_kegiatan'] = 'Masukkan tanggal kegiatan yang valid.';
    }
    if (strlen($data['lokasi']) > 150) {
        $galat['lokasi'] = 'Lokasi maksimal 150 karakter.';
    }
    if (!array_key_exists($data['tingkat_kegiatan'], TINGKAT_LABEL)) {
        $galat['tingkat_kegiatan'] = 'Pilih tingkat kegiatan yang valid.';
    }
    if ($data['capaian'] === '' || strlen($data['capaian']) > 150) {
        $galat['capaian'] = 'Capaian wajib diisi.';
    }
    if ($data['deskripsi'] === '') {
        $galat['deskripsi'] = 'Deskripsi atau keterangan wajib diisi.';
    }
    if ($data['tautan_bukti'] !== '' && !url_http_valid($data['tautan_bukti'])) {
        $galat['tautan_bukti'] = 'Masukkan URL lengkap diawali http:// atau https://.';
    }

    return [$data, $galat];
}

$koneksi = sambung_basis_data();
