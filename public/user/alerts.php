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
</head>
<body class="min-h-screen bg-slate-900 text-slate-100">
  <div class="flex">
    <?php $active = 'alerts'; require __DIR__ . '/sidebar.php'; ?>
    <main class="flex-1 p-8">
      <h2 class="text-2xl mb-4">Alerts</h2>
      <div class="bg-white/5 rounded-lg p-4">
        <table class="w-full text-sm">
          <thead class="text-left text-slate-300"><tr><th>Type</th><th>Value</th><th>Status</th><th>Time</th></tr></thead>
          <tbody>
            <?php if(!$alerts): ?>
              <tr><td colspan="4" class="text-slate-400">No alerts.</td></tr>
            <?php else: foreach($alerts as $a): ?>
              <tr class="border-b border-white/5">
                <td><?=htmlspecialchars($a['type'] ?? 'unknown')?></td>
                <td><?=htmlspecialchars($a['value'] ?? '-')?></td>
                <td class="text-red-400 font-semibold"><?=htmlspecialchars($a['status'] ?? 'new')?></td>
                <td><?=htmlspecialchars($a['time'] ?? '-')?></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </main>
  </div>
</body>
</html>
