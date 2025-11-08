<?php
require_once __DIR__ . '/../../src/lib/auth.php';
require_once __DIR__ . '/../../src/lib/firebase.php';
require_role('user');
$u = current_user();
$config = require __DIR__ . '/../../src/config.php';

$assigned = $u['assigned_node'] ?? null;
$summary = [];
$sensors = null;
$online = false;
if ($assigned){
  $sensors = get_node_sensors($assigned);
  $summary['last_seen'] = $sensors['last_seen'] ?? 'N/A';
  // Consider node online if sensors array present and last_seen looks set
  $online = is_array($sensors) && !empty($sensors['last_seen']);
} else {
  $summary['last_seen'] = 'N/A';
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>User Dashboard - <?=$config['APP_NAME']?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/fire-alert/assets/css/theme.css">
</head>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-red-950 to-slate-900 text-slate-100">
  <div class="flex">
    <?php $active = 'dashboard'; require __DIR__ . '/sidebar.php'; ?>
    <main class="flex-1 p-6 max-w-7xl">
      <header class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-extrabold">Dashboard</h2>
        <div class="text-sm text-slate-300">Last updated: <span id="lastUpdated"><?=$summary['last_seen'] ?? 'N/A'?></span></div>
      </header>

      <section class="grid grid-cols-3 gap-4">
        <div class="p-4 feature-card">
          <h3 class="text-sm">Assigned Node</h3>
          <?php if ($assigned): ?>
            <div class="text-xl font-bold"><?=htmlspecialchars($assigned)?></div>
          <?php else: ?>
            <div class="text-xl font-bold">None</div>
            <div class="text-sm text-slate-400">You have no nodes assigned.</div>
            <div class="mt-2"><a href="/fire-alert/public/admin/profile_requests.php" class="btn-primary inline-block">Request Access</a></div>
          <?php endif; ?>
        </div>
        <div class="p-4 feature-card">
          <h3 class="text-sm">Active Alerts</h3>
          <div class="text-xl font-bold">0</div>
        </div>
        <div class="p-4 feature-card">
          <h3 class="text-sm">Status</h3>
          <?php if (!$assigned): ?>
            <div class="text-slate-400">No node assigned</div>
          <?php else: ?>
            <?php if ($online): ?>
              <div class="flex items-center gap-2"><span class="h-3 w-3 rounded-full bg-green-400 animate-pulse"></span> Online</div>
            <?php else: ?>
              <div class="flex items-center gap-2"><span class="h-3 w-3 rounded-full bg-slate-400"></span> Offline / No data</div>
            <?php endif; ?>
          <?php endif; ?>
        </div>
      </section>

      <section class="mt-6">
        <h3 class="text-xl mb-2">Latest Readings</h3>
        <div class="p-4 feature-card">
          <?php if (!$assigned): ?>
            <div class="text-slate-400">No nodes are assigned to your account. Request access to see readings.</div>
          <?php elseif ($sensors && is_array($sensors)): ?>
            <pre><?=htmlspecialchars(json_encode($sensors, JSON_PRETTY_PRINT))?></pre>
          <?php else: ?>
            <div class="text-slate-400">No sensor data available for the assigned node.</div>
          <?php endif; ?>
        </div>
      </section>
    </main>
  </div>

  <script src="/fire-alert/assets/js/main.js"></script>
</body>
</html>
