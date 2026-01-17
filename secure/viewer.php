<?php
// secure/viewer.php
// Soal 2: Mitigasi LFI dengan Whitelist & Basename (CPMK081)

$content = "";
$status = "";

if (isset($_GET['file'])) {
    $file = $_GET['file'];
    
    // Mitigasi 1: Whitelist (Hanya daftar file ini yang boleh dibuka)
    $allowed_files = ['welcome.txt', 'info.txt', 'notes.txt'];

    // Mitigasi 2: Basename (Mengambil nama file saja, menghapus ../ atau path traversal)
    $safe_file = basename($file);

    if (in_array($safe_file, $allowed_files)) {
        // Simulasi pembacaan file yang aman
        $content = "Menampilkan isi dari file: <strong>" . htmlspecialchars($safe_file) . "</strong><br><br>";
        $content .= "<em>[ Konten file " . htmlspecialchars($safe_file) . " berhasil dimuat secara aman ]</em>";
        $status = "success";
    } else {
        $content = "Akses Ditolak: File <strong>" . htmlspecialchars($safe_file) . "</strong> tidak ada dalam daftar putih (whitelist).";
        $status = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure File Viewer - UAS Keamanan Data</title>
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
        .viewer-card {
            width: 100%;
            max-width: 600px;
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
        .file-list {
            background-color: #f8fafc;
            border-radius: 0.75rem;
            padding: 1rem;
            border: 1px solid #e2e8f0;
        }
        .btn-secure {
            background: #10b981;
            color: white;
            border: none;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            border-radius: 0.5rem;
            text-decoration: none;
            font-size: 0.85rem;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .btn-secure:hover {
            background: #059669;
            color: white;
            transform: translateY(-1px);
        }
        .output-display {
            background-color: #1e293b;
            color: #f1f5f9;
            padding: 1.5rem;
            border-radius: 1rem;
            font-family: 'Courier New', Courier, monospace;
            margin-top: 1.5rem;
            border-left: 5px solid #10b981;
        }
    </style>
</head>
<body>

<div class="viewer-card">
    <div class="text-center mb-4">
        <span class="secure-badge mb-3 d-inline-block">🛡️ Verified Secure Mode</span>
        <h3 class="fw-bold text-dark">Secure File Viewer</h3>
        <p class="text-muted small">Pilih file untuk dilihat (Akses dibatasi Whitelist)</p>
    </div>

    <div class="file-list mb-4">
        <label class="small fw-bold text-secondary text-uppercase d-block mb-2">File Tersedia:</label>
        <div class="d-flex gap-2">
            <a href="?file=welcome.txt" class="btn btn-secure">welcome.txt</a>
            <a href="?file=info.txt" class="btn btn-secure">info.txt</a>
            <a href="?file=notes.txt" class="btn btn-secure">notes.txt</a>
        </div>
    </div>

    <?php if ($content !== ""): ?>
        <div class="alert alert-<?= $status; ?> border-0 shadow-sm mb-0">
            <small><?= $content; ?></small>
        </div>
        <?php if ($status === "success"): ?>
            <div class="output-display shadow-sm">
                <small class="text-success fw-bold">// Output:</small><br>
                Akses file diizinkan oleh sistem keamanan.
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="text-center mt-4 pt-3">
        <a href="../index.php" class="text-decoration-none small text-muted">
            ← Kembali ke Dashboard
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>