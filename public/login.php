<?php
// public/login.php
require_once __DIR__ . '/../src/lib/auth.php';
$config = require __DIR__ . '/../src/config.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
  $email = $_POST['email'] ?? '';
  $pass = $_POST['password'] ?? '';
  $selected_role = $_POST['role'] ?? null; // role selected on the login form
  if (login_attempt($email, $pass)){
    $u = current_user();
    // Security: ensure the selected role (if provided) matches the role stored for the user.
    if ($selected_role && $selected_role !== $u['role']){
      $err = 'Selected role does not match your account role.';
    } else {
      // Redirect based on the user's actual role
      if ($u['role'] === 'admin') header('Location: /fire-alert/public/admin/dashboard.php');
      else header('Location: /fire-alert/public/user/dashboard.php');
      exit;
    }
  } else {
    $err = 'Invalid credentials.';
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login - <?=htmlspecialchars($config['APP_NAME'])?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/fire-alert/assets/css/theme.css">
  <style>
    /* small helper to ensure particle z-index below modal */
    .login-wrapper{ position:relative; min-height:100vh; }
  </style>
</head>
<body class="login-wrapper bg-gradient-to-br from-slate-900 via-red-950 to-slate-900 text-slate-100">
  <!-- Particles layer -->
  <div class="particles" aria-hidden="true">
    <div class="particle" style="width:10px;height:10px;left:8%;top:18%;background:#fbbf24;animation-duration:5.2s"></div>
    <div class="particle" style="width:14px;height:14px;right:10%;top:22%;background:#ef4444;animation-duration:4.6s;animation-delay:.4s"></div>
    <div class="particle" style="width:12px;height:12px;left:25%;bottom:22%;background:#f59e0b;animation-duration:4.8s;animation-delay:.9s"></div>
    <div class="particle" style="width:16px;height:16px;right:30%;bottom:16%;background:#fbbf24;animation-duration:6s;animation-delay:1.2s"></div>
  </div>

  <div class="flex items-center justify-center min-h-screen px-4">
    <div class="glass-effect p-8 rounded-2xl shadow-xl w-full max-w-md relative z-10">
      <div class="flex items-center gap-4 mb-6">
        <div class="h-12 w-12 bg-gradient-to-br from-amber-400 to-red-500 rounded-xl flex items-center justify-center text-2xl logo-glow">🔥</div>
        <div>
          <div class="text-2xl font-extrabold gradient-text">FireGuard IoT</div>
          <div class="text-sm text-slate-400">Smart Fire, Smoke & Gas Monitoring</div>
        </div>
      </div>

      <?php if($err): ?>
        <div class="mb-4 status-danger"><?=htmlspecialchars($err)?></div>
      <?php endif;?>

      <form method="post" class="space-y-4">
        <div>
          <label class="block text-sm text-slate-300 mb-2">Email</label>
          <input name="email" type="email" placeholder="you@example.com" required class="input-field w-full" />
        </div>

        <div>
          <label class="block text-sm text-slate-300 mb-2">Password</label>
          <input name="password" type="password" placeholder="Password" required class="input-field w-full" />
        </div>

        <div>
          <label class="block text-sm text-slate-300 mb-2">Role</label>
          <select name="role" class="input-field w-full">
            <option value="">-- SELECT ROLE --</option>
            <option value="admin">Admin</option>
            <option value="user">User</option>
          </select>
        </div>

        <div class="flex items-center justify-between">
          <a href="#" class="forgot-link text-sm">Forgot Password?</a>
          <button type="submit" class="btn-primary">Login</button>
        </div>
      </form>

      <div class="mt-6 text-center login-footer">
        <small>Contact: contact@fireguard.io</small>
      </div>
    </div>
  </div>

  <script>
    // tiny enhancement: close errors after a few seconds
    document.addEventListener('DOMContentLoaded', function(){
      const err = document.querySelector('.status-danger');
      if (err) setTimeout(()=>err.style.display='none', 6000);
    });
  </script>
  <script src="/fire-alert/assets/js/main.js"></script>
</body>
</html>
