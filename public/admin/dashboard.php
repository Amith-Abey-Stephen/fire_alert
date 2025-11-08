<?php
require_once __DIR__ . '/../../src/lib/auth.php';
require_once __DIR__ . '/../../src/lib/db.php';
require_role('admin');
$config = require __DIR__ . '/../../src/config.php';
$pdo = getPDO();
$totalNodes = $pdo->query('SELECT COUNT(*) AS c FROM nodes')->fetchColumn();
$totalUsers = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Dashboard - <?=$config['APP_NAME']?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-red-900 to-slate-900 text-slate-100">
  <div class="flex">
    <?php $active = 'dashboard'; include __DIR__ . '/sidebar.php'; ?>
    <main class="flex-1 p-8">
      <h1 class="text-3xl mb-6">Admin Dashboard</h1>
      <div class="grid grid-cols-4 gap-4">
        <div class="p-4 bg-white/5 rounded">Total Nodes<br><div class="text-2xl font-bold"><?=$totalNodes?></div></div>
        <div class="p-4 bg-white/5 rounded">Total Users<br><div class="text-2xl font-bold"><?=$totalUsers?></div></div>
        <div class="p-4 bg-white/5 rounded">Active Alerts<br><div class="text-2xl font-bold">0</div></div>
        <div class="p-4 bg-white/5 rounded">System Uptime<br><div class="text-2xl font-bold">--</div></div>
      </div>
    </main>
  </div>
</body>
</html>
