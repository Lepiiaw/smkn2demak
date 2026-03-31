<?php
session_start();
include 'koneksi.php';

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';

if (isset($_POST['btn-login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = "Username dan password wajib diisi.";
    } else {
        $us = mysqli_real_escape_string($conn, $username);
        $result = mysqli_query($conn, "SELECT * FROM admin WHERE username = '$us' LIMIT 1");
        $admin  = mysqli_fetch_assoc($result);

        if ($admin && password_verify($password, $admin['password'])) {
            // Login berhasil
            session_regenerate_id(true); // Cegah session fixation
            $_SESSION['admin_id']       = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_nama']     = $admin['nama'];

            $redirect = $_SESSION['redirect_after_login'] ?? 'index.php';
            unset($_SESSION['redirect_after_login']);
            header("Location: $redirect");
            exit;
        } else {
            $error = "Username atau password salah.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SMK Bisa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2D3250;
            --accent:  #7077A1;
            --red:     #ff4757;
            --success: #06925e;
            --danger:  #e74141;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            min-height: 100vh;
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow: hidden;
        }
        /* Animated background blobs */
        body::before, body::after {
            content: '';
            position: fixed;
            border-radius: 50%;
            opacity: 0.12;
            animation: blob 8s ease-in-out infinite;
        }
        body::before {
            width: 500px; height: 500px;
            background: var(--red);
            top: -150px; right: -100px;
        }
        body::after {
            width: 400px; height: 400px;
            background: var(--accent);
            bottom: -100px; left: -80px;
            animation-delay: -4s;
        }
        @keyframes blob {
            0%,100% { transform: scale(1) rotate(0deg); }
            50%      { transform: scale(1.15) rotate(20deg); }
        }
        .login-wrapper {
            position: relative; z-index: 10;
            width: 100%; max-width: 420px;
            padding: 1rem;
        }
        .login-card {
            background: rgba(255,255,255,0.97);
            border-radius: 20px;
            padding: 2.5rem 2.5rem 2rem;
            box-shadow: 0 24px 64px rgba(0,0,0,0.35);
            animation: slideUp 0.5s cubic-bezier(.34,1.56,.64,1) both;
        }
        @keyframes slideUp {
            from { opacity:0; transform: translateY(40px) scale(0.97); }
            to   { opacity:1; transform: translateY(0) scale(1); }
        }
        .brand {
            text-align: center;
            margin-bottom: 2rem;
        }
        .brand .logo-icon {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 18px;
            display: inline-flex; align-items: center; justify-content: center;
            margin-bottom: 1rem;
            box-shadow: 0 8px 24px rgba(45,50,80,0.3);
        }
        .brand .logo-icon i { color: white; font-size: 1.8rem; }
        .brand h1 {
            font-size: 1.7rem; font-weight: 700;
            color: var(--primary); margin: 0;
        }
        .brand h1 span { color: var(--red); }
        .brand p { color: #888; font-size: 0.9rem; margin-top: 4px; }

        .alert-error {
            background: #fef2f2; border: 1px solid #fecaca;
            border-left: 4px solid var(--danger);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            display: flex; align-items: center; gap: 8px;
            color: #991b1b;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            animation: shake 0.4s ease;
        }
        @keyframes shake {
            0%,100%{transform:translateX(0)}
            20%{transform:translateX(-6px)}
            40%{transform:translateX(6px)}
            60%{transform:translateX(-4px)}
            80%{transform:translateX(4px)}
        }

        .form-group {
            margin-bottom: 1.2rem;
        }
        .form-group label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }
        .input-wrap {
            position: relative;
        }
        .input-wrap i {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%);
            color: #9ca3af; font-size: 0.95rem;
            pointer-events: none;
        }
        .input-wrap input {
            width: 100%;
            padding: 12px 14px 12px 42px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.2s;
            background: #f9fafb;
            outline: none;
        }
        .input-wrap input:focus {
            border-color: var(--accent);
            background: white;
            box-shadow: 0 0 0 4px rgba(112,119,161,0.12);
        }
        /* Toggle password */
        .toggle-pw {
            position: absolute; right: 14px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none;
            cursor: pointer; color: #9ca3af;
            font-size: 0.95rem; padding: 0;
        }
        .toggle-pw:hover { color: var(--accent); }

        .btn-login {
            width: 100%;
            padding: 13px;
            background: var(--primary);
            color: white;
            border: none; border-radius: 10px;
            font-size: 1rem; font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            margin-top: 1.5rem;
        }
        .btn-login:hover {
            background: var(--accent);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(45,50,80,0.3);
        }
        .btn-login:active { transform: translateY(0); }

        .footer-hint {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.8rem;
            color: #9ca3af;
        }
        .footer-hint strong { color: var(--accent); }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">
        <div class="brand">
            <div class="logo-icon"><i class="fas fa-graduation-cap"></i></div>
            <h1>SMK <span>Bisa</span></h1>
            <p>Sistem Informasi Akademik</p>
        </div>

        <?php if ($error): ?>
        <div class="alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="post" autocomplete="off">
            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-wrap">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" id="username"
                           placeholder="Masukkan username"
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                           required autofocus>
                </div>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" id="password"
                           placeholder="Masukkan password" required>
                    <button type="button" class="toggle-pw" onclick="togglePassword()" tabindex="-1">
                        <i class="fas fa-eye" id="pw-icon"></i>
                    </button>
                </div>
            </div>
            <button type="submit" name="btn-login" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Masuk
            </button>
        </form>

        <p class="footer-hint">
            Default: <strong>admin</strong> / <strong>password</strong><br>
            Ganti segera di <strong>Setting → Akun Admin</strong>
        </p>
    </div>
</div>
<script>
function togglePassword() {
    const pw   = document.getElementById('password');
    const icon = document.getElementById('pw-icon');
    if (pw.type === 'password') {
        pw.type = 'text';
        icon.className = 'fas fa-eye-slash';
    } else {
        pw.type = 'password';
        icon.className = 'fas fa-eye';
    }
}
</script>
</body>
</html>