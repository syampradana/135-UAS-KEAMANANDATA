<?php
// secure/comment.php
// Soal 2: Mitigasi XSS dengan Validasi Input & Output Encoding (CPMK081) 

$safe_msg = "";
if (isset($_GET['msg'])) {
    // Mitigasi: Mengubah karakter khusus HTML menjadi entitas teks agar tidak dieksekusi browser 
    // Ini mencegah penyerang menjalankan script melalui input komentar (Reflected XSS) 
    $safe_msg = htmlspecialchars($_GET['msg'], ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Comment - UAS Keamanan Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .comment-card {
            width: 100%;
            max-width: 500px;
            padding: 2.5rem;
            border: none;
            border-radius: 1.5rem;
            box-shadow: 0 20px 50px rgba(16, 185, 129, 0.1);
            background: #ffffff;
        }
        .secure-badge {
            font-size: 0.75rem;
            background: #ecfdf5;
            color: #065f46;
            padding: 0.5rem 1.2rem;
            border-radius: 2rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            border: 1px solid #d1fae5;
        }
        .btn-secure {
            background: #10b981;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            border-radius: 0.75rem;
            transition: all 0.3s ease;
        }
        .btn-secure:hover {
            background: #059669;
            color: white;
            transform: translateY(-2px);
        }
        .output-box {
            background-color: #f8fafc;
            border: 1px dashed #10b981;
            border-radius: 0.75rem;
            padding: 1rem;
            margin-top: 1.5rem;
            word-wrap: break-word;
        }
        .form-control {
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
        }
        .form-control:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }
    </style>
</head>
<body>

<div class="comment-card">
    <div class="text-center mb-4">
        <span class="secure-badge mb-3 d-inline-block">🛡️ Verified Secure Mode</span>
        <h3 class="fw-bold text-dark">Papan Komentar</h3>
        [cite_start]<p class="text-muted small">Fitur Mitigasi XSS: Output Encoding Aktif [cite: 2]</p>
    </div>

    <form method="GET">
        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary text-uppercase">Pesan Komentar</label>
            <textarea name="msg" class="form-control" rows="3" placeholder="Tulis komentar Anda di sini..." required></textarea>
        </div>
        <button type="submit" class="btn btn-secure w-100 shadow-sm">Kirim Komentar Aman</button>
    </form>

    <?php if ($safe_msg !== ""): ?>
        <div class="output-box">
            <label class="small fw-bold text-success text-uppercase d-block mb-1">Hasil Output (Tersanitasi):</label>
            <p class="mb-0 text-dark"><?= $safe_msg; ?></p>
        </div>
        <div class="mt-2 text-center">
            [cite_start]<small class="text-muted" style="font-size: 0.7rem;">Karakter berbahaya telah diubah menjadi entitas HTML. [cite: 2]</small>
        </div>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="../index.php" class="text-decoration-none small text-muted">
            ← Kembali ke Dashboard
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>