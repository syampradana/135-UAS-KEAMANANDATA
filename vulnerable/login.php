<?php
// vulnerable/login.php
// Soal 1: Login (Rentan Brute Force / Password lemah) 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Celah: Tidak ada hashing dan tidak ada pembatasan percobaan login (Brute Force) 
    if ($username === 'admin' && $password === 'admin123') {
        $status = "success";
        $message = "Login Berhasil! (Sistem ini tidak aman)";
    } else {
        $status = "danger";
        $message = "Login Gagal!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vulnerable Login - UAS Keamanan Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #fff5f5; /* Background kemerahan tipis */
            font-family: 'Inter', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 2.5rem;
            border: 2px solid #feb2b2; /* Border merah */
            border-radius: 1.5rem;
            box-shadow: 0 20px 40px rgba(220, 53, 69, 0.1);
            background: #ffffff;
        }
        .btn-danger {
            padding: 0.8rem;
            font-weight: 600;
            border-radius: 0.75rem;
            transition: all 0.3s ease;
        }
        .vulnerable-badge {
            font-size: 0.75rem;
            background: #fff5f5;
            color: #c53030;
            padding: 0.4rem 1rem;
            border-radius: 2rem;
            font-weight: 700;
            text-transform: uppercase;
            border: 1px solid #feb2b2;
        }
        .form-control {
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
        }
        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(220, 53, 69, 0.1);
            border-color: #dc3545;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <span class="vulnerable-badge mb-3 d-inline-block">⚠️ Vulnerable Mode (No Protect)</span>
        <h3 class="fw-bold text-dark">Login User</h3>
        [cite_start]<p class="text-muted small">Simulasi Login Tanpa Enkripsi & Rate Limit [cite: 2]</p>
    </div>

    <?php if (isset($message)): ?>
        <div class="alert alert-<?= $status; ?> alert-dismissible fade show border-0 shadow-sm" role="alert">
            <small><?= $message; ?></small>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
        </div>
        <div class="mb-4">
            <label class="form-label small fw-bold text-secondary">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>
        <button type="submit" class="btn btn-danger w-100 mb-3 shadow-sm">Login (Tanpa Proteksi)</button>
        <div class="text-center">
            <a href="../index.php" class="text-decoration-none small text-muted">
                ← Kembali ke Dashboard
            </a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>