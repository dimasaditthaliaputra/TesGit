<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';

$code = isset($_GET['code']) ? $_GET['code'] : '';

if (empty($code)) {
    header("Location: service.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Berhasil</title>
    <link href="<?php echo BASE_URL; ?>assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; display: flex; align-items: center; justify-content: center; height: 100vh; font-family: 'Segoe UI', sans-serif; }
        .success-card { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); text-align: center; max-width: 600px; width: 100%; border-top: 5px solid #007bff; }
        .code-box { background: #e7f1ff; border: 2px dashed #007bff; color: #007bff; font-size: 1.5rem; font-weight: bold; padding: 15px; margin: 20px 0; border-radius: 10px; letter-spacing: 2px; }
        .btn-home { background: #007bff; color: white; border-radius: 50px; padding: 10px 30px; text-decoration: none; font-weight: 600; }
        .btn-home:hover { background: #0056b3; color: white; }
    </style>
</head>
<body>
    <div class="success-card">
        <h2 class="text-success fw-bold mb-3">Terima Kasih!</h2>
        <p class="text-muted">Permintaan booking ruangan Anda telah kami terima.<br>Silakan simpan <b>Kode Booking</b> di bawah ini untuk mengecek status:</p>
        
        <div class="code-box"><?php echo htmlspecialchars($code); ?></div>
        
        <p class="small text-muted mb-4">Gunakan kode ini di menu "Cek Status" pada halaman layanan.</p>
        
        <a href="service_main.php" class="btn btn-home">Kembali ke Beranda</a>
    </div>
</body>
</html>