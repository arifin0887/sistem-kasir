<?php
session_start();

// CSRF Token Generation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';
unset($_SESSION['error']);

$remember_me = isset($_COOKIE['remember_username']) ? $_COOKIE['remember_username'] : '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - FinGo</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link href="../NiceAdmin/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../NiceAdmin/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  
  <style>
    body {
      background: linear-gradient(135deg, #2980b9, #6dd5fa);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Poppins', sans-serif;
    }
    .login-card {
      background: rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(12px);
      box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.4);
      border-radius: 20px;
      padding: 35px;
      width: 100%;
      max-width: 400px;
      color: #ffffff;
      animation: fadeIn 1s ease;
    }
    .logo {
      font-size: 2rem;
      font-weight: 700;
      color: #ffffff;
      margin-bottom: 20px;
      text-align: center;
    }
    .btn-primary {
      background: linear-gradient(to right, #1e3c72, #2a5298);
      border: none;
      font-weight: 600;
      letter-spacing: 1px;
    }
    .btn-primary:hover {
      background: linear-gradient(to right, #2a5298, #1e3c72);
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .form-control {
      background: rgba(255, 255, 255, 0.25);
      border: 1px solid rgba(255, 255, 255, 0.3);
      color: #fff;
    }
    .form-control::placeholder {
      color: #d0d0d0;
    }
    .alert {
      background: rgba(255, 0, 0, 0.7);
      border: none;
      color: white;
    }
    label {
      font-weight: 500;
    }
    .password-toggle {
      cursor: pointer;
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
    }
    .password-container {
      position: relative;
    }
  </style>
</head>

<body>

  <div class="login-card">
    <div class="logo">FinGo</div>

    <?php if (!empty($error)) : ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <form action="login_proses.php" method="POST" novalidate id="loginForm">
      <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" id="username" name="username" 
               placeholder="Masukkan username" required
               value="<?= htmlspecialchars($remember_me, ENT_QUOTES, 'UTF-8') ?>">
      </div>

      <div class="mb-3 password-container">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" 
               placeholder="Masukkan password" required>
        <i class="bi bi-eye-slash password-toggle" id="togglePassword"></i>
      </div>

      <div class="mb-3 form-check">
        <input type="checkbox" class="form-check-input" id="remember" name="remember" 
               <?= $remember_me ? 'checked' : '' ?>>
        <label class="form-check-label" for="remember">Ingat Saya</label>
      </div>

      <button type="submit" class="btn btn-primary w-100 mb-3">Login</button>

      <div class="text-center">
        <a href="lupa_password.php" class="text-white">Lupa Password?</a>
      </div>
    </form>
  </div>

  <script src="../NiceAdmin/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- CAPTCHA API -->
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  
  <script>
    // Toggle Password Visibility
    document.getElementById('togglePassword').addEventListener('click', function() {
      const passwordInput = document.getElementById('password');
      const icon = this;
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
      } else {
        passwordInput.type = 'password';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
      }
    });

    // Client-side Validation
    document.getElementById('loginForm').addEventListener('submit', function(e) {
      const username = document.getElementById('username').value.trim();
      const password = document.getElementById('password').value.trim();
      
      if (!username || !password) {
        e.preventDefault();
        alert('Username dan password harus diisi!');
      }
      
      // Validasi tambahan bisa ditambahkan di sini
    });
  </script>
</body>
</html>