<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard UAS Keamanan Data - Dhendra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body { 
            background-color: #f8fafc; 
            font-family: 'Inter', sans-serif;
            color: #1e293b;
        }
        .hero { 
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%); 
            color: white; 
            padding: 80px 0; 
            margin-bottom: 40px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .card { 
            transition: all 0.3s ease; 
            border: none; 
            border-radius: 1.5rem;
            overflow: hidden;
        }
        .card:hover { 
            transform: translateY(-10px); 
            box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
        }
        .list-group-item {
            padding: 1.2rem;
            border-left: none;
            border-right: none;
            transition: all 0.2s;
            font-weight: 500;
        }
        .list-group-item:hover {
            background-color: #f1f5f9;
            padding-left: 1.5rem;
        }
        .badge-status {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 0.4rem 0.8rem;
            border-radius: 2rem;
        }
        .vulnerable-side { border-top: 8px solid #ef4444; }
        .secure-side { border-top: 8px solid #10b981; }
        
        .icon-box {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            margin-right: 15px;
        }
    </style>
</head>
<body>
    <div class="hero text-center">
        <div class="container">
            <span class="badge bg-primary mb-3 px-3 py-2 rounded-pill">PROJEK UAS PRAKTIKUM</span>
            <h1 class="display-4 fw-bold">Simulasi Keamanan Web</h1>
            <p class="lead opacity-75">Implementasi Perbandingan Modul Rentan (Vulnerable) vs Modul Aman (Secure)</p>
            <div class="mt-4">
                <small class="text-light opacity-50">Nama : Syampradana Rasyiid Prasetyo/135/D</small></p>
                <small class="text-light opacity-50">Dosen Penguji: Dr. Dhendra Marutho, S.Kom., M.Kom</small>
            </div>
        </div>
    </div>

    <div class="container pb-5">
        <div class="row g-4 justify-content-center">
            
            <div class="col-lg-5 col-md-6">
                <div class="card h-100 shadow-sm vulnerable-side">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4">
                            <div class="icon-box bg-danger bg-opacity-10 text-danger">
                                <i class="bi bi-unlock-fill fs-4"></i>
                            </div>
                            <div>
                                <h3 class="card-title mb-0 fw-bold text-danger">Folder: /vulnerable</h3>
                                <span class="badge-status bg-danger bg-opacity-10 text-danger">Tanpa Sanitasi</span>
                            </div>
                        </div>
                        
                        <p class="text-muted small mb-4">Modul yang dirancang dengan celah keamanan untuk tujuan simulasi pengujian (Soal 1).</p>
                        
                        <div class="list-group shadow-sm rounded-4">
                            <a href="vulnerable/login.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-shield-slash me-2 text-danger"></i> Login (Brute Force)</span>
                                <i class="bi bi-chevron-right small opacity-50"></i>
                            </a>
                            <a href="vulnerable/comment.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-code-slash me-2 text-danger"></i> Komentar (Reflected XSS)</span>
                                <i class="bi bi-chevron-right small opacity-50"></i>
                            </a>
                            <a href="vulnerable/viewer.php?file=welcome.txt" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-folder-x me-2 text-danger"></i> File Viewer (LFI Risk)</span>
                                <i class="bi bi-chevron-right small opacity-50"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 col-md-6">
                <div class="card h-100 shadow-sm secure-side">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4">
                            <div class="icon-box bg-success bg-opacity-10 text-success">
                                <i class="bi bi-shield-check fs-4"></i>
                            </div>
                            <div>
                                <h3 class="card-title mb-0 fw-bold text-success">Folder: /secure</h3>
                                <span class="badge-status bg-success bg-opacity-10 text-success">Mitigasi Aktif</span>
                            </div>
                        </div>
                        
                        <p class="text-muted small mb-4">Modul yang telah diimplementasikan kontrol keamanan dan enkripsi (Soal 2).</p>
                        
                        <div class="list-group shadow-sm rounded-4">
                            <a href="secure/login.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-key-fill me-2 text-success"></i> Login (Bcrypt & Rate Limit)</span>
                                <i class="bi bi-chevron-right small opacity-50"></i>
                            </a>
                            <a href="secure/comment.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-braces me-2 text-success"></i> Komentar (Sanitized)</span>
                                <i class="bi bi-chevron-right small opacity-50"></i>
                            </a>
                            <a href="secure/viewer.php?file=welcome.txt" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-safe2-fill me-2 text-success"></i> File Viewer (Whitelist)</span>
                                <i class="bi bi-chevron-right small opacity-50"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="mt-5 text-center">
            <div class="alert alert-info d-inline-block border-0 shadow-sm px-4 rounded-pill">
                <i class="bi bi-info-circle-fill me-2"></i> Aplikasi berjalan di <strong>Localhost</strong> untuk simulasi akademik.
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>