<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventory PHP</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Custom Elite Styles -->
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body {
            background: radial-gradient(circle at top right, #0f172a, #020617);
            height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Outfit', sans-serif;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .btn-primary {
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            background: #6366f1;
            border: none;
        }
        .btn-primary:hover {
            background: #4f46e5;
        }
        .form-control {
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card p-4 shadow-2xl border-0" style="background: rgba(255,255,255,0.95); backdrop-filter: blur(10px);">
                    <div class="text-center mb-4">
                        <div class="bg-primary d-inline-flex p-3 rounded-circle mb-3 shadow-lg" style="background: var(--primary-gradient) !important;">
                            <i class="bi bi-intersect fs-1 text-white"></i>
                        </div>
                        <h2 class="fw-black mt-2 text-dark" style="letter-spacing: -2px; font-size: 2.5rem;">NEXUS STOCK</h2>
                        <p class="text-muted small text-uppercase fw-bold" style="letter-spacing: 2px;">Inteligencia Logística</p>
                    </div>
                    
                    <?php if(isset($_GET["error"])): ?>
                        <div class="alert alert-danger border-0 shadow-sm small d-flex align-items-center">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            Credenciales incorrectas.
                        </div>
                    <?php endif; ?>

                    <form action="backend/acceso.php" method="post">
                        <div class="mb-3">
                            <label class="form-label text-dark fw-semibold small">Usuario</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-person"></i></span>
                                <input type="text" name="username" class="form-control bg-light border-0" placeholder="admin" required autofocus>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-dark fw-semibold small">Contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" class="form-control bg-light border-0" placeholder="••••••••" required>
                            </div>
                        </div>
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg shadow-lg">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Ingresar
                            </button>
                        </div>
                    </form>
                </div>
                <div class="text-center mt-4 text-white-50">
                    <small>© 2026 Sistema de Gestión Pro</small>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
