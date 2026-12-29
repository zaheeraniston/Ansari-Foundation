<?php
declare(strict_types=1);

/**
 * Ansari Foundation Assam — Core Configuration & Helpers
 * Compatible with PHP 8.0+ / MySQL (InnoDB, utf8mb4)
 */

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_samesite', 'Lax');
    session_start();
}

date_default_timezone_set('Asia/Kolkata');

// Load optional server-specific overrides (gitignored so live credentials stay safe)
if (is_file(__DIR__ . '/db.local.php')) {
    require_once __DIR__ . '/db.local.php';
}

// Database Configuration (override via db.local.php or environment variables in production)
if (!defined('DB_HOST')) define('DB_HOST', getenv('AFA_DB_HOST') ?: '127.0.0.1');
if (!defined('DB_NAME')) define('DB_NAME', getenv('AFA_DB_NAME') ?: 'afa_db');
if (!defined('DB_USER')) define('DB_USER', getenv('AFA_DB_USER') ?: 'root');
if (!defined('DB_PASS')) define('DB_PASS', getenv('AFA_DB_PASS') ?: '');

define('APP_ROOT', dirname(__DIR__));

// Auto-detect BASE_URL relative to DOCUMENT_ROOT
(function (): void {
    $docRoot = str_replace('\\', '/', rtrim((string)($_SERVER['DOCUMENT_ROOT'] ?? ''), '/\\'));
    $appRoot = str_replace('\\', '/', rtrim(APP_ROOT, '/\\'));
    if ($docRoot !== '' && str_starts_with(strtolower($appRoot), strtolower($docRoot))) {
        $rel = substr($appRoot, strlen($docRoot));
        define('BASE_URL', rtrim($rel, '/'));
    } else {
        define('BASE_URL', '');
    }
})();

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    $clean = ltrim($path, '/');
    return (BASE_URL === '' ? '' : BASE_URL) . '/' . $clean;
}

function full_url(string $path = ''): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return $scheme . '://' . $host . url($path);
}

function redirect(string $path): never
{
    $target = (str_starts_with($path, 'http://') || str_starts_with($path, 'https://'))
        ? $path
        : url($path);
    header('Location: ' . $target);
    exit;
}

function settings_all(bool $refresh = false): array
{
    static $cache = null;
    if ($cache === null || $refresh) {
        $cache = [];
        try {
            $stmt = db()->query('SELECT setting_key, setting_value FROM settings');
            while ($row = $stmt->fetch()) {
                $cache[$row['setting_key']] = (string)($row['setting_value'] ?? '');
            }
        } catch (Throwable $ex) {
            $cache = [];
        }
    }
    return $cache;
}

function setting(string $key, string $default = ''): string
{
    $all = settings_all();
    return array_key_exists($key, $all) && $all[$key] !== '' ? $all[$key] : $default;
}

function money_inr(float|int|string $amount): string
{
    $num = (float)$amount;
    $neg = $num < 0;
    $num = abs($num);
    $decimals = (floor($num) != $num) ? 2 : 0;
    $parts = explode('.', number_format($num, $decimals, '.', ''));
    $intPart = $parts[0];
    $decPart = $parts[1] ?? '';

    if (strlen($intPart) > 3) {
        $last3 = substr($intPart, -3);
        $rest = substr($intPart, 0, -3);
        $rest = (string)preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
        $intPart = $rest . ',' . $last3;
    }

    return ($neg ? '-' : '') . '₹' . $intPart . ($decPart !== '' ? '.' . $decPart : '');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string)$_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): void
{
    $sent = (string)($_POST['csrf_token'] ?? '');
    $stored = (string)($_SESSION['csrf_token'] ?? '');
    if ($stored === '' || !hash_equals($stored, $sent)) {
        http_response_code(403);
        die('Invalid or expired security token. Please refresh the page and try again.');
    }
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }
    if (isset($_SESSION['_flash'][$key])) {
        $msg = (string)$_SESSION['_flash'][$key];
        unset($_SESSION['_flash'][$key]);
        return $msg;
    }
    return null;
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = (string)preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim($text, '-');
    return $text !== '' ? $text : 'item-' . bin2hex(random_bytes(3));
}

function next_code(string $table, string $column, string $prefix): string
{
    $year = date('Y');
    $like = $prefix . '-' . $year . '-%';
    $allowedTables = [
        'donations' => 'receipt_no',
        'members' => 'member_code',
        'volunteers' => 'ref_code',
        'certificates' => 'cert_code',
        'notices' => 'ref_no',
    ];
    if (!isset($allowedTables[$table]) || $allowedTables[$table] !== $column) {
        throw new InvalidArgumentException('Invalid code table/column.');
    }

    $stmt = db()->prepare("SELECT `$column` FROM `$table` WHERE `$column` LIKE ? ORDER BY id DESC LIMIT 1");
    $stmt->execute([$like]);
    $last = $stmt->fetchColumn();
    $seq = 1;
    if (is_string($last) && preg_match('/-(\d+)$/', $last, $m)) {
        $seq = (int)$m[1] + 1;
    }
    return sprintf('%s-%s-%04d', $prefix, $year, $seq);
}

/**
 * Hardened file upload with extension + MIME validation
 */
function handle_upload(
    array $file,
    string $subDir,
    array $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'pdf'],
    int $maxBytes = 8388608
): ?string {
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('File upload failed (error code ' . (int)$file['error'] . ').');
    }
    if (($file['size'] ?? 0) > $maxBytes) {
        throw new RuntimeException('File exceeds maximum allowed size (' . round($maxBytes / 1048576) . ' MB).');
    }

    $ext = strtolower(pathinfo((string)($file['name'] ?? ''), PATHINFO_EXTENSION));
    $allowedLower = array_map('strtolower', $allowedExt);
    if (!in_array($ext, $allowedLower, true)) {
        throw new RuntimeException('Invalid file type. Allowed: ' . implode(', ', $allowedLower));
    }

    // MIME inspection using finfo
    $mimeMap = [
        'jpg' => ['image/jpeg', 'image/pjpeg'],
        'jpeg' => ['image/jpeg', 'image/pjpeg'],
        'png' => ['image/png'],
        'webp' => ['image/webp'],
        'pdf' => ['application/pdf'],
        'mp4' => ['video/mp4'],
    ];
    if (class_exists('finfo') && isset($mimeMap[$ext])) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = (string)$finfo->file((string)$file['tmp_name']);
        if (!in_array($mime, $mimeMap[$ext], true)) {
            throw new RuntimeException('Uploaded file content does not match its extension.');
        }
    }

    $safeDir = (string)preg_replace('/[^a-z0-9_-]/i', '', $subDir);
    $targetDir = APP_ROOT . '/uploads/' . $safeDir;
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0775, true);
    }

    $filename = $safeDir . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.' . $ext;
    $destination = $targetDir . '/' . $filename;
    if (!move_uploaded_file((string)$file['tmp_name'], $destination)) {
        throw new RuntimeException('Could not save uploaded file.');
    }

    return 'uploads/' . $safeDir . '/' . $filename;
}

/**
 * Safely delete an uploaded file from disk when its DB record is removed
 */
function delete_upload(?string $relativePath): void
{
    if (!$relativePath) {
        return;
    }
    $clean = ltrim(str_replace('\\', '/', $relativePath), '/');
    if (!str_starts_with($clean, 'uploads/')) {
        return;
    }
    $baseReal = realpath(APP_ROOT . '/uploads');
    $fileReal = realpath(APP_ROOT . '/' . $clean);
    if ($baseReal && $fileReal && str_starts_with($fileReal, $baseReal) && is_file($fileReal)) {
        @unlink($fileReal);
    }
}

function clean_phone_wa(string $phone): string
{
    $digits = (string)preg_replace('/\D+/', '', $phone);
    if (strlen($digits) === 10) {
        return '91' . $digits;
    }
    return $digits;
}

function whatsapp_general_url(string $message = ''): string
{
    $phone = clean_phone_wa(setting('whatsapp', '919181164864'));
    $base = 'https://wa.me/' . $phone;
    return $message !== '' ? $base . '?text=' . rawurlencode($message) : $base;
}

function whatsapp_receipt_url(array $donation): string
{
    $phone = clean_phone_wa((string)($donation['donor_phone'] ?? ''));
    $receiptNo = (string)($donation['receipt_no'] ?? '');
    $name = (string)($donation['donor_name'] ?? 'Donor');
    $amount = money_inr((float)($donation['amount'] ?? 0));
    $status = strtoupper((string)($donation['payment_status'] ?? 'pending'));
    $org = setting('org_name', 'Ansari Foundation Assam');

    $viewUrl = full_url('receipt.php?no=' . rawurlencode($receiptNo));
    $pdfUrl = full_url('receipt.php?no=' . rawurlencode($receiptNo) . '&print=1');
    $verifyUrl = full_url('verify.php?q=' . rawurlencode($receiptNo));

    $msg = "Dear {$name},\n"
        . "Thank you for your generous donation of {$amount} to {$org}.\n\n"
        . "Receipt No: {$receiptNo}\n"
        . "Status: {$status}\n\n"
        . "View Receipt: {$viewUrl}\n"
        . "Print / Save PDF: {$pdfUrl}\n"
        . "Verify Online: {$verifyUrl}\n\n"
        . "With gratitude,\n{$org}";

    return 'https://wa.me/' . $phone . '?text=' . rawurlencode($msg);
}

function amount_in_words_inr(float|int $amount): string
{
    $num = (int)round((float)$amount);
    if ($num === 0) {
        return 'Zero Rupees Only';
    }

    $ones = [
        '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
        'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen',
        'Seventeen', 'Eighteen', 'Nineteen',
    ];
    $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

    $convertTwo = static function (int $n) use ($ones, $tens): string {
        if ($n < 20) {
            return $ones[$n];
        }
        return $tens[(int)floor($n / 10)] . ($n % 10 !== 0 ? ' ' . $ones[$n % 10] : '');
    };

    $parts = [];
    $crore = (int)floor($num / 10000000);
    $num %= 10000000;
    if ($crore > 0) {
        $parts[] = ($crore >= 100 ? $ones[(int)floor($crore / 100)] . ' Hundred ' : '') . $convertTwo($crore % 100) . ' Crore';
    }

    $lakh = (int)floor($num / 100000);
    $num %= 100000;
    if ($lakh > 0) {
        $parts[] = $convertTwo($lakh) . ' Lakh';
    }

    $thousand = (int)floor($num / 1000);
    $num %= 1000;
    if ($thousand > 0) {
        $parts[] = $convertTwo($thousand) . ' Thousand';
    }

    $hundred = (int)floor($num / 100);
    $num %= 100;
    if ($hundred > 0) {
        $parts[] = $ones[$hundred] . ' Hundred';
    }

    if ($num > 0) {
        if (!empty($parts)) {
            $parts[] = 'and ' . $convertTwo($num);
        } else {
            $parts[] = $convertTwo($num);
        }
    }

    return trim((string)preg_replace('/\s+/', ' ', implode(' ', $parts))) . ' Rupees Only';
}

function log_activity(string $action, string $details = ''): void
{
    try {
        $adminId = isset($_SESSION['admin_id']) ? (int)$_SESSION['admin_id'] : null;
        $stmt = db()->prepare('INSERT INTO activity_logs (admin_id, action, details) VALUES (?, ?, ?)');
        $stmt->execute([$adminId, mb_substr($action, 0, 115), mb_substr($details, 0, 390)]);
    } catch (Throwable $ex) {
        // Silent fail to avoid blocking primary workflows
    }
}
