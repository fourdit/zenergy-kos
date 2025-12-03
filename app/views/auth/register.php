<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Zenergy Kos</title>
    <link rel="stylesheet" href="<?= CSS_URL ?>/style.css">
</head>
<body>
    <div class="gradient-bg">
        <div class="auth-container">
            <!-- Welcome Section -->
            <div class="auth-welcome">
                <h1>Selamat Datang!</h1>
                <p>Bergabunglah dengan Zenergy Kos untuk mengelola listrik kos Anda dengan lebih efisien.</p>
            </div>

            <!-- Register Card -->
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

                <h2 style="text-align: center; margin-bottom: 0.5rem;">Daftar Akun</h2>
                <p style="text-align: center; color: var(--gray-600); margin-bottom: 2rem;">
                    Buat akun baru Anda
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
                <form method="POST" action="<?= BASE_URL ?>/auth/register">
                    <div class="form-group">
                        <label class="form-label required">Nama Pengguna</label>
                        <input type="text" name="nama" class="form-input" 
                               placeholder="Nama lengkap Anda" 
                               value="<?= $nama ?? '' ?>" required autofocus>
                    </div>

                    <div class="form-group">
                        <label class="form-label required">Email</label>
                        <input type="email" name="email" class="form-input" 
                               placeholder="email@example.com" 
                               value="<?= $email ?? '' ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label required">Password</label>
                        <input type="password" name="password" class="form-input" 
                               placeholder="Minimal 6 karakter" required>
                        <small class="form-helper">Password minimal 6 karakter</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label required">Daftar sebagai:</label>
                        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                            <div class="form-check">
                                <input type="radio" name="role" value="owner" id="role-owner" 
                                       <?= (isset($role) && $role == 'owner') || !isset($role) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="role-owner">Owner</label>
                            </div>
                            <div class="form-check">
                                <input type="radio" name="role" value="penghuni" id="role-penghuni"
                                       <?= isset($role) && $role == 'penghuni' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="role-penghuni">Penghuni</label>
                            </div>
                            <div class="form-check">
                                <input type="radio" name="role" value="penjaga" id="role-penjaga"
                                       <?= isset($role) && $role == 'penjaga' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="role-penjaga">Penjaga</label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-cyan btn-block">
                        Register
                    </button>
                </form>

                <p style="text-align: center; margin-top: 1.5rem; font-size: 0.875rem; color: var(--gray-600);">
                    Sudah punya akun?
                    <a href="<?= BASE_URL ?>/auth/login" style="color: var(--primary-cyan); font-weight: 600;">
                        Login sekarang
                    </a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>