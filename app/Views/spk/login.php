<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SPK Sensor Navigasi Robot SAR</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F4F6F9; }
        .navbar-custom { background-color: #1F4E79; }
        .btn-primary-custom { background-color: #1F4E79; border-color: #1F4E79; }
        .btn-primary-custom:hover { background-color: #2E75B6; border-color: #2E75B6; }
    </style>
</head>
<body>
<nav class="navbar navbar-dark navbar-custom mb-5">
    <div class="container">
        <span class="navbar-brand fw-bold mb-0">SPK SENSOR SAR — METODE SAW</span>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-1">Masuk ke Sistem</h4>
                    <p class="text-muted small mb-4">Gunakan akun terdaftar pada tabel <code>users</code>.</p>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
                    <?php endif; ?>

                    <form action="<?= site_url('auth/proses-login') ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" value="<?= old('email') ?>"
                                   class="form-control" placeholder="admin@sar.local" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary btn-primary-custom w-100">
                            Login
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>