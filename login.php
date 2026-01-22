<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin | Fraksi PDI Perjuangan DPRD</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & Icon -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #b11226, #7a0c1a);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border-radius: 15px;
            overflow: hidden;
        }
        .login-left {
            background: #b11226;
            color: white;
            padding: 40px;
        }
        .login-right {
            padding: 40px;
        }
        .btn-pdip {
            background: #b11226;
            color: white;
        }
        .btn-pdip:hover {
            background: #8f0e1f;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg login-card">
                <div class="row g-0">

                    <!-- LEFT -->
                    <div class="col-md-5 login-left d-flex flex-column justify-content-center text-center">
                        <h3 class="fw-bold mb-3">Admin Fraksi PDIP</h3>
                        <p class="mb-0">
                            Sistem Informasi Aspirasi & Pengaduan Masyarakat
                        </p>
                        <i class="bi bi-shield-lock-fill fs-1 mt-4"></i>
                    </div>

                    <!-- RIGHT -->
                    <div class="col-md-7 login-right">
                        <h4 class="fw-bold text-center mb-4">Login Administrator</h4>

                        <form action="proses_login.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-person-fill"></i>
                                    </span>
                                    <input type="text" name="username" class="form-control" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock-fill"></i>
                                    </span>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-pdip w-100 fw-bold">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <small class="text-muted">
                                © <?php echo date('Y'); ?> Fraksi PDI Perjuangan DPRD
                            </small>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
