<?php
// php/contact_process.php
header('Content-Type: application/json; charset=utf-8');

// Mengecek apakah request berasal dari AJAX
$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

// Memanggil file yang dibutuhkan
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/config.php';

// Validasi metode request harus POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metode tidak diizinkan.']);
    exit;
}

// Ambil dan validasi input dari form
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');
$token   = $_POST['csrf_token'] ?? '';

// Validasi CSRF Token
if (!csrf_validate($token)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Token CSRF tidak valid.']);
    exit;
}

// Validasi input kosong
if ($name === '' || $email === '' || $subject === '' || $message === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Semua kolom wajib diisi.']);
    exit;
}

// Validasi format email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Email tidak valid.']);
    exit;
}

try {
    // Simpan data ke database
    $pdo = get_pdo();
    $stmt = $pdo->prepare("INSERT INTO contacts (name, email, subject, message, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $name, $email, $subject, $message,
        $_SERVER['REMOTE_ADDR'] ?? null,
        substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255)
    ]);
    $saved = $stmt->rowCount() > 0;
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan ke database: ' . $e->getMessage()]);
    exit;
}

// Opsional: mengirim email via PHPMailer (jika terpasang)
$emailSent = false;
$emailError = null;

try {
    if (class_exists('\PHPMailer\PHPMailer\PHPMailer')) {
        require_once __DIR__ . '/../vendor/autoload.php';
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        
        // Konfigurasi SMTP jika tersedia
        if (SMTP_HOST && SMTP_USER) {
            $mail->isSMTP();
            $mail->Host = SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = SMTP_USER;
            $mail->Password = SMTP_PASS;
            $mail->SMTPSecure = SMTP_SECURE;
            $mail->Port = SMTP_PORT;
        }

        // Konfigurasi email pengirim dan penerima
        $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
        $mail->addAddress(MAIL_TO);
        $mail->Subject = '[Kontak Sekolah] ' . $subject;

        // Isi email
        $body = "Nama: {$name}\nEmail: {$email}\n\nPesan:\n{$message}";
        $mail->Body = $body;

        // Kirim email
        $mail->send();
        $emailSent = true;
    }
} catch (Throwable $e) {
    $emailError = $e->getMessage();
}

// Respon ke client
if ($saved) {
    $msg = 'Pesan berhasil dikirim.';
    if (!$emailSent) {
        $msg .= ' (Catatan: Email tidak dikirim karena PHPMailer belum terpasang/terkonfigurasi.)';
    }
    echo json_encode(['success' => true, 'message' => $msg]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan pesan.']);
}
