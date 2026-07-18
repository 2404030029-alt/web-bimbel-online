<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NOIR ACADEMY | Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #090909;
            --card: #121212;
            --border: #2a2a2a;
            --primary: #E63946;
            --text: #F5F5F5;
            --muted: #9E9E9E;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: radial-gradient(circle at top left, #161616 0%, var(--bg) 60%);
            min-height: 100vh;
            color: var(--text);
        }
        .auth-card {
            background: rgba(18, 18, 18, 0.9);
            border: 1px solid var(--border);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.35);
            backdrop-filter: blur(10px);
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), #ff4d5a);
            border: none;
        }
        .btn-primary-custom:hover { opacity: .95; }
        .form-control {
            background: #0f0f0f;
            border: 1px solid var(--border);
            color: var(--text);
        }
        .form-control:focus {
            background: #0f0f0f;
            color: var(--text);
            border-color: var(--primary);
            box-shadow: 0 0 0 .2rem rgba(230,57,70,.25);
        }
        .brand { color: var(--primary); }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-lg-5 col-md-7">
                <div class="auth-card p-4 p-lg-5">
                    <div class="text-center mb-4">
                        <h1 class="brand fw-bold mb-1">NOIR ACADEMY</h1>
                        <p class="text-muted">Belajar Lebih Pintar. Tumbuh Lebih Kuat.</p>
                    </div>
                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger rounded-3"><?= $this->session->flashdata('error') ?></div>
                    <?php endif; ?>
                    <?= form_open('auth/do_login') ?>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary-custom w-100 py-2 fw-semibold">Masuk</button>
                    <?= form_close() ?>
                        <div class="mt-3 small text-center" style="color: var(--muted);">
                            Demo akun: admin@noir.academy / admin123
                        </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

