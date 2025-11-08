<?php
require_once __DIR__ . '/../../src/lib/auth.php';
require_once __DIR__ . '/../../src/lib/firebase.php';
require_role('user');
$config = require __DIR__ . '/../../src/config.php';
$u = current_user();
$assigned = $u['assigned_node'] ?? null;
$alerts = [];
if ($assigned) $alerts = get_node_alerts($assigned) ?? [];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Alerts - <?=$config['APP_NAME']?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/fire-alert/assets/css/theme.css">
</head>
  </head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-red-950 to-slate-900 text-slate-100">
  <div class="flex">
    <?php $active = 'alerts'; require __DIR__ . '/sidebar.php'; ?>
    <main class="flex-1 p-6 max-w-7xl">
      <h2 class="text-2xl mb-4 font-extrabold">Alerts</h2>
      <div class="space-y-4">
        <?php if (!$alerts): ?>
          <div class="p-4 feature-card text-slate-300">No alerts.</div>
        <?php else: foreach($alerts as $a):
          $status = strtolower($a['status'] ?? 'new');
          $border = 'border-slate-600';
          if (strpos($status,'crit') !== false || $status === 'critical') $border = 'border-red-500';
          elseif (strpos($status,'warn') !== false || $status === 'warning') $border = 'border-amber-400';
        ?>
          <div class="p-4 bg-white/5 rounded glass-effect border-l-4 <?= $border ?>">
            <div class="flex items-start justify-between">
              <div>
                <div class="font-semibold text-slate-100"><?=htmlspecialchars($a['type'] ?? 'unknown')?></div>
                <div class="text-sm text-slate-300"><?=htmlspecialchars($a['value'] ?? '-')?></div>
              </div>
              <div class="text-right">
                <div class="text-sm <?= ($border === 'border-red-500') ? 'status-danger' : 'text-amber-400' ?> font-semibold"><?=htmlspecialchars($a['status'] ?? 'new')?></div>
                <div class="text-xs text-slate-400 mt-1"><?=htmlspecialchars($a['time'] ?? '-')?></div>
              </div>
            </div>
          </div>
        <?php endforeach; endif; ?>
      </div>
    </main>
  </div>

  <script src="/fire-alert/assets/js/main.js"></script>
</body>
</html>
