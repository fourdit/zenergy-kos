<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Dashboard' ?> - Zenergy Kos</title>
    <link rel="stylesheet" href="<?= CSS_URL ?>/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <div class="navbar-content">
                <!-- Brand Logo -->
                <a href="<?= BASE_URL ?>/<?= $_SESSION['role'] ?>/dashboard" class="navbar-brand">
                    <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #FF8C42 0%, #FFB800 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                        ⚡
                    </div>
                    <span>ZENERGY</span>
                </a>

                <!-- Menu -->
                <div class="navbar-menu">
                    <a href="<?= BASE_URL ?>/<?= $_SESSION['role'] ?>/dashboard" class="navbar-link">
                        Dashboard
                    </a>
                    <a href="<?= BASE_URL ?>/profile/index" class="navbar-link">
                        Profil
                    </a>
                    <a href="<?= BASE_URL ?>/auth/logout" class="navbar-link" 
                       onclick="return confirm('Yakin ingin logout?')">
                        Logout
                    </a>

                    <!-- Avatar -->
                    <a href="<?= BASE_URL ?>/profile/index">
                        <?php if (!empty($_SESSION['foto_profil'])): ?>
                            <img src="<?= UPLOAD_PROFIL_URL ?>/<?= $_SESSION['foto_profil'] ?>" 
                                 alt="Profil" class="avatar">
                        <?php else: ?>
                            <div class="avatar" style="background: var(--primary-cyan); color: white; display: flex; align-items: center; justify-content: center; font-weight: 600;">
                                <?= strtoupper(substr($_SESSION['nama'], 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Message -->
    <?php
    $flash = getFlashMessage();
    if ($flash): ?>
        <div class="container" style="margin-top: 1rem;">
            <div class="alert alert-<?= $flash['type'] == 'success' ? 'success' : ($flash['type'] == 'warning' ? 'warning' : 'error') ?>">
                <?= $flash['message'] ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Main Content -->
    <main>