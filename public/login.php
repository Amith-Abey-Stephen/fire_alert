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
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 to-red-800 flex items-center justify-center">
  <div class="backdrop-blur-md bg-white/5 p-8 rounded-xl shadow-xl w-full max-w-md">
    <h1 class="text-3xl font-bold text-white mb-4">FireAlert — Login</h1>
    <?php if($err): ?>
      <div class="bg-red-600 text-white p-3 rounded mb-4"><?=htmlspecialchars($err)?></div>
    <?php endif;?>
    <form method="post" class="space-y-4">
      <input name="email" type="email" placeholder="Email" required class="w-full p-3 rounded bg-white/10 text-white placeholder:text-slate-200">
      <input name="password" type="password" placeholder="Password" required class="w-full p-3 rounded bg-white/10 text-white">
      <label class="block text-sm text-slate-200">Role</label>
      <select name="role" class="w-full p-3 rounded bg-white/10 text-white">
        <option value="" class="text-black">-- SELECT ROLE --</option>
        <option value="admin" class="text-black">Admin</option>
        <option value="user" class="text-black">User</option>
      </select>
      <button type="submit" class="w-full py-3 rounded bg-gradient-to-r from-red-600 to-orange-500 text-white font-semibold hover:scale-105 transition">Login</button>
    </form>
    <p class="mt-4 text-sm text-slate-200">Contact: contact@firealert.io</p>
  </div>
</body>
</html>
