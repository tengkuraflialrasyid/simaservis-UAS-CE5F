<?php
session_start();

require __DIR__ . '/config.php';

// Composer autoload
$autoload = dirname(__DIR__) . '/vendor/autoload.php';

if (file_exists($autoload)) {
    require_once $autoload;
}

// Autoload controller dan model
spl_autoload_register(function ($class) {
    $folder = str_ends_with($class, 'Controller')
        ? '/controllers/'
        : '/models/';

    $file = __DIR__ . $folder . $class . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// Query database
function q($sql, $params = []) {
    global $db;

    $stmt = $db->prepare($sql);
    $stmt->execute($params);

    return $stmt;
}

// Escape HTML
function e($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Format rupiah
function rp($value) {
    return 'Rp ' . number_format(
        (float) $value,
        0,
        ',',
        '.'
    );
}

// Redirect
function go($url) {
    header("Location: $url");
    exit;
}

// CSRF
function csrf() {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(16));

    return '<input type="hidden" name="csrf" value="' .
        e($_SESSION['csrf']) . '">';
}

// Hak akses
function role(...$roles) {
    if (!in_array(
        $_SESSION['u']['role'] ?? '',
        $roles,
        true
    )) {
        http_response_code(403);
        exit('Akses ditolak');
    }
}

// Tampilkan view
function view($nama, $data = []) {
    extract($data);

    ob_start();

    require __DIR__ . "/views/$nama.php";

    $isi = ob_get_clean();

    require __DIR__ . '/views/layout.php';
}

// Badge status
function badge($status) {
    $warna = [
        'Diterima' => 'secondary',
        'Diagnosa' => 'info',
        'Menunggu persetujuan biaya' => 'warning',
        'Dalam perbaikan' => 'primary',
        'Selesai - siap diambil' => 'success',
        'Diambil' => 'dark',
        'Dibatalkan' => 'danger'
    ];

    $class = $warna[$status] ?? 'secondary';

    return '<span class="badge text-bg-' .
        $class . '">' . e($status) . '</span>';
}
