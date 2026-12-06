<?php
/**
 * index.php
 * Entry point + router aplikasi PawCare (MVVM PHP Native).
 *
 * URL: index.php?entity=<kunjungan|hewan|pemilik|dokter>&action=<index|create|store|edit|update|delete>&id=<n>
 *
 * Alur: Router -> menginisialisasi Model & ViewModel -> ViewModel meng-bind
 * template Views/*.html -> hasil render ditampilkan ke browser.
 */
declare(strict_types=1);
session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/Models/PemilikModel.php';
require_once __DIR__ . '/Models/DokterModel.php';
require_once __DIR__ . '/Models/HewanModel.php';
require_once __DIR__ . '/Models/KunjunganModel.php';
require_once __DIR__ . '/ViewModels/LayoutViewModel.php';
require_once __DIR__ . '/ViewModels/PemilikViewModel.php';
require_once __DIR__ . '/ViewModels/DokterViewModel.php';
require_once __DIR__ . '/ViewModels/HewanViewModel.php';
require_once __DIR__ . '/ViewModels/KunjunganViewModel.php';

/** Simpan pesan sementara lalu redirect (pola Post/Redirect/Get). */
function redirect(string $entity, string $type = '', string $message = ''): never
{
    if ($message !== '') {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }
    header('Location: index.php?entity=' . urlencode($entity));
    exit;
}

// ---- 1. Koneksi & Model ----
try {
    $db = Database::connect();
} catch (PDOException $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Pastikan MySQL berjalan dan klinik_hewan.sql sudah di-import.');
}
$pemilikModel   = new PemilikModel($db);
$dokterModel    = new DokterModel($db);
$hewanModel     = new HewanModel($db);
$kunjunganModel = new KunjunganModel($db);

// ---- 2. Baca request ----
$entity = $_GET['entity'] ?? 'kunjungan';
$action = $_GET['action'] ?? 'index';
$id     = isset($_GET['id']) ? (int) $_GET['id'] : null;
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';

// ---- 3. Pilih ViewModel sesuai entity ----
$viewModel = match ($entity) {
    'pemilik'   => new PemilikViewModel($pemilikModel),
    'dokter'    => new DokterViewModel($dokterModel),
    'hewan'     => new HewanViewModel($hewanModel, $pemilikModel),
    'kunjungan' => new KunjunganViewModel($kunjunganModel, $hewanModel, $dokterModel),
    default     => null,
};

$layout = new LayoutViewModel();

if ($viewModel === null) {
    http_response_code(404);
    echo $layout->render('Tidak ditemukan', '<div class="card empty-page"><h1>404</h1><p>Halaman tidak ditemukan.</p><a class="btn btn-primary" href="index.php">Kembali</a></div>', '');
    exit;
}

$titles = ['kunjungan' => 'Kunjungan', 'hewan' => 'Hewan', 'pemilik' => 'Pemilik', 'dokter' => 'Dokter'];
$content = '';

// ---- 4. Jalankan aksi ----
switch ($action) {
    case 'create': // tampilkan form tambah
        $content = $viewModel->form();
        break;

    case 'store': // proses tambah
        if (!$isPost) redirect($entity);
        [$ok, $message, $data] = $viewModel->save(null, $_POST);
        if ($ok) redirect($entity, 'success', $message);
        $content = $viewModel->form(null, $data, $message); // tampilkan ulang + error
        break;

    case 'edit': // tampilkan form edit
        if ($id === null || !$viewModel->exists($id)) redirect($entity, 'error', 'Data tidak ditemukan.');
        $content = $viewModel->form($id);
        break;

    case 'update': // proses edit
        if (!$isPost || $id === null || !$viewModel->exists($id)) redirect($entity, 'error', 'Data tidak ditemukan.');
        [$ok, $message, $data] = $viewModel->save($id, $_POST);
        if ($ok) redirect($entity, 'success', $message);
        $content = $viewModel->form($id, $data, $message);
        break;

    case 'delete': // proses hapus (hanya lewat POST)
        if (!$isPost || $id === null) redirect($entity);
        [$ok, $message] = $viewModel->delete($id);
        redirect($entity, $ok ? 'success' : 'error', $message);

    default: // index -> daftar data
        $content = $viewModel->index();
}

// ---- 5. Render layout + flash message ----
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

echo $layout->render($titles[$entity], $content, $entity, $flash);
