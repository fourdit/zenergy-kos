<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Zenergy Kos</title>
    <link rel="stylesheet" href="<?= CSS_URL ?>/style.css">
</head>
<body>
    <div class="gradient-bg">
        <div class="auth-container">
            <!-- Welcome Section -->
            <div class="auth-welcome">
                <h1>Selamat Datang!</h1>
                <p>Kelola penggunaan listrik kos-kosan Anda dengan mudah dan transparan.</p>
            </div>

            <!-- Login Card -->
            <div class="auth-card">
                <!-- Logo -->
                <div style="text-align: center; margin-bottom: 2rem;">
                    <div style="display: inline-flex; align-items: center; gap: 0.75rem;">
                        <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #FF8C42 0%, #FFB800 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                            ⚡
                        </div>
                        <span style="font-size: 1.5rem; font-weight: 700; color: #FF8C42;">ZENERGY</span>
                    </div>
                </div>

                <h2 style="text-align: center; margin-bottom: 0.5rem;">Login</h2>
                <p style="text-align: center; color: var(--gray-600); margin-bottom: 2rem;">
                    Masuk ke akun Anda
                </p>

                <!-- Flash Message -->
                <?php
                $flash = getFlashMessage();
                if ($flash): ?>
                    <div class="alert alert-<?= $flash['type'] == 'success' ? 'success' : 'error' ?>">
                        <?= $flash['message'] ?>
                    </div>
                <?php endif; ?>

                <!-- Form -->
                <form method="POST" action="<?= BASE_URL ?>/auth/login">
                    <div class="form-group">
                        <label class="form-label required">Email</label>
                        <input type="email" name="email" class="form-input" placeholder="email@example.com" required autofocus>
                    </div>

                    <div class="form-group">
                        <label class="form-label required">Password</label>
                        <input type="password" name="password" class="form-input" placeholder="Masukkan password" required>
                        <div style="text-align: right; margin-top: 0.5rem;">
                            <a href="<?= BASE_URL ?>/auth/register" style="font-size: 0.875rem; color: var(--primary-cyan);">
                                Register
                            </a>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-cyan btn-block">
                        Login
                    </button>
                </form>

                <p style="text-align: center; margin-top: 1.5rem; font-size: 0.875rem; color: var(--gray-600);">
                    Belum punya akun?
                    <a href="<?= BASE_URL ?>/auth/register" style="color: var(--primary-cyan); font-weight: 600;">
                        Daftar sekarang
                    </a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>