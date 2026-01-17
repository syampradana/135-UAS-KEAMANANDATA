<?php
// vulnerable/comment.php
// Soal 1: Input komentar (rentan XSS)

// Celah: Reflected XSS karena data input langsung ditampilkan tanpa filter atau sanitasi
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vulnerable Comment - UAS Keamanan Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #fff5f5; /* Latar belakang kemerahan */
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
            border: 2px solid #feb2b2;
            border-radius: 1.5rem;
            box-shadow: 0 20px 40px rgba(220, 53, 69, 0.1);
            background: #ffffff;
        }
        .vulnerable-badge {
            font-size: 0.75rem;
            background: #fff5f5;
            color: #c53030;
            padding: 0.5rem 1.2rem;
            border-radius: 2rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            border: 1px solid #feb2b2;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            border-radius: 0.75rem;
            transition: all 0.3s ease;
        }
        .btn-danger:hover {
            background: #c82333;
            transform: translateY(-2px);
        }
        .output-box {
            background-color: #fffaf0;
            border: 1px dashed #f56565;
            border-radius: 0.75rem;
            padding: 1rem;
            margin-top: 1.5rem;
            word-wrap: break-word;
        }
        .form-control {
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            border: 1px solid #fed7d7;
        }
        .form-control:focus {
            border-color: #f56565;
            box-shadow: 0 0 0 4px rgba(245, 101, 101, 0.1);
        }
    </style>
</head>
<body>

<div class="comment-card">
    <div class="text-center mb-4">
        <span class="vulnerable-badge mb-3 d-inline-block">⚠️ Vulnerable Mode (No Filter)</span>
        <h3 class="fw-bold text-dark">Papan Komentar</h3>
        <p class="text-muted small">Input tidak difilter - Rentan serangan XSS</p>
    </div>

    <form method="GET">
        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary text-uppercase">Pesan Komentar</label>
            <textarea name="msg" class="form-control" rows="3" placeholder="Tulis komentar Anda di sini..." required></textarea>
        </div>
        <button type="submit" class="btn btn-danger w-100 shadow-sm">Kirim Komentar (Rentan)</button>
    </form>

    <?php if (isset($_GET['msg'])): ?>
        <div class="output-box">
            <label class="small fw-bold text-danger text-uppercase d-block mb-1">Hasil Output (Unsafe):</label>
            <p class="mb-0 text-dark">
                <?php 
                    // Perbaikan: Menghapus tag sitasi sistem yang menyebabkan error
                    // Menampilkan data langsung tanpa sanitasi untuk mendemonstrasikan XSS
                    echo "Pesan Anda: " . $_GET['msg']; 
                ?>
            </p>
        </div>
        <div class="mt-2 text-center text-danger">
            <small style="font-size: 0.7rem;">⚠️ Kerentanan: Input ditampilkan tanpa encoding/sanitasi.</small>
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