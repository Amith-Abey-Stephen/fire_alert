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
  <link rel="stylesheet" href="/fire-alert/assets/css/theme.css">
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-red-950 to-slate-900 text-slate-100">
  <div class="flex">
    <?php $active = 'dashboard'; include __DIR__ . '/sidebar.php'; ?>

    <main class="flex-1 p-6 max-w-7xl">
      <!-- Top header -->
      <div class="glass-effect p-4 rounded-2xl mb-6 flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-extrabold">Dashboard</h1>
          <div class="text-sm text-slate-400">Welcome back, Administrator</div>
        </div>
        <div class="flex items-center gap-4">
          <div class="relative">
            <input placeholder="Search nodes, alerts..." class="input-field pl-3 pr-10 w-64" />
            <svg class="w-4 h-4 absolute right-3 top-3 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
          </div>
          <button class="btn-secondary p-2 rounded-full" title="Notifications">
            <span class="relative inline-block">
              🔔
              <span class="absolute -top-1 -right-1 w-3 h-3 rounded-full bg-amber-400 border border-white/20"></span>
            </span>
          </button>
          <div class="h-10 w-10 rounded-full glass-effect flex items-center justify-center">AD</div>
        </div>
      </div>

      <?php
        // basic active alerts count (best-effort; adjust statuses as your schema uses)
        try{
          $activeAlerts = (int) $pdo->query("SELECT COUNT(*) FROM alerts WHERE status IN ('active','critical')")->fetchColumn();
        } catch (Exception $e){
          $activeAlerts = 0;
        }
      ?>

      <!-- Alerts banner -->
      <?php if($activeAlerts > 0): ?>
        <div class="feature-card p-4 rounded-2xl mb-6 border border-red-500/20 bg-red-500/8 animate-pulse-glow">
          <div class="flex items-center gap-4">
            <div class="text-2xl">🚨</div>
            <div class="flex-1">
              <div class="font-semibold text-red-300">Active Alerts — <?=$activeAlerts?> ongoing</div>
              <div class="text-sm text-slate-300">Click "All Alerts" to review and acknowledge events.</div>
            </div>
            <a href="/fire-alert/public/all_alerts.php" class="btn-primary">View Alerts</a>
          </div>
        </div>
      <?php else: ?>
        <div class="feature-card p-4 rounded-2xl mb-6 border border-green-500/20 bg-green-500/8">
          <div class="flex items-center gap-4">
            <div class="text-2xl">✅</div>
            <div>
              <div class="font-semibold text-green-400">All Systems Normal</div>
              <div class="text-sm text-slate-300">No active alerts at this time.</div>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <!-- Stat cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="feature-card p-6">
          <div class="flex items-center justify-between mb-3">
            <div class="h-12 w-12 bg-gradient-to-br from-amber-400 to-red-500 rounded-xl flex items-center justify-center text-2xl">🔥</div>
            <div class="px-3 py-1 rounded-full text-xs font-medium status-success">Online</div>
          </div>
          <h3 class="text-3xl font-bold"><?=$totalNodes?></h3>
          <p class="text-sm text-slate-400">Total Nodes</p>
        </div>

        <div class="feature-card p-6">
          <div class="flex items-center justify-between mb-3">
            <div class="h-12 w-12 bg-slate-800 rounded-xl flex items-center justify-center text-2xl">👥</div>
            <div class="px-3 py-1 rounded-full text-xs font-medium bg-amber-500/10 text-amber-400 border border-amber-500/20">Admin</div>
          </div>
          <h3 class="text-3xl font-bold"><?=$totalUsers?></h3>
          <p class="text-sm text-slate-400">Total Users</p>
        </div>

        <div class="feature-card p-6">
          <div class="flex items-center justify-between mb-3">
            <div class="h-12 w-12 bg-slate-800 rounded-xl flex items-center justify-center text-2xl">⚙️</div>
            <div class="px-3 py-1 rounded-full text-xs font-medium status-warning">Warnings</div>
          </div>
          <h3 class="text-3xl font-bold">0</h3>
          <p class="text-sm text-slate-400">Active Warnings</p>
        </div>

        <div class="feature-card p-6">
          <div class="flex items-center justify-between mb-3">
            <div class="h-12 w-12 bg-slate-800 rounded-xl flex items-center justify-center text-2xl">⏱️</div>
            <div class="px-3 py-1 rounded-full text-xs font-medium bg-slate-800 text-slate-300">Uptime</div>
          </div>
          <h3 class="text-3xl font-bold">--</h3>
          <p class="text-sm text-slate-400">System Uptime</p>
        </div>
      </div>

      <!-- Placeholder for charts / recent alerts table -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="feature-card p-6 lg:col-span-2">
          <div class="text-sm text-slate-400 mb-4">Activity (24h)</div>
          <div class="h-48 bg-gradient-to-br from-slate-800 to-slate-700 rounded flex items-center justify-center text-slate-400">Chart Placeholder</div>
        </div>

        <div class="feature-card p-6">
          <div class="text-sm text-slate-400 mb-4">Recent Alerts</div>
          <div class="text-slate-400 text-sm">No recent alerts</div>
        </div>
      </div>

    </main>
    <script src="/fire-alert/assets/js/main.js"></script>
  </div>
</body>
</html>
