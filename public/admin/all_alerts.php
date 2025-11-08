<?php
require_once __DIR__ . '/../../src/lib/auth.php';
require_once __DIR__ . '/../../src/lib/db.php';
require_role('admin');
$config = require __DIR__ . '/../../src/config.php';
$pdo = getPDO();
$alerts = $pdo->query('SELECT * FROM alerts ORDER BY created_at DESC LIMIT 200')->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>All Alerts - <?=$config['APP_NAME']?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-900 text-slate-100">
  <div class="flex">
    <aside class="w-72 bg-gradient-to-b from-red-800 to-slate-800 p-6 min-h-screen">
      <div class="text-2xl font-bold text-white mb-6">🔥 FireAlert</div>
    </aside>
    <main class="flex-1 p-8">
      <h1 class="text-2xl mb-4">All Alerts</h1>
      <div class="bg-white/5 p-4 rounded overflow-auto">
        <table class="w-full text-sm">
          <thead class="text-left text-slate-300"><tr><th>Node</th><th>Type</th><th>Value</th><th>Status</th><th>Time</th></tr></thead>
          <tbody>
            <?php if(!$alerts): ?>
              <tr><td colspan="5" class="text-slate-400">No alerts recorded.</td></tr>
            <?php else: foreach($alerts as $a): ?>
              <tr class="border-b border-white/5">
                <td><?=htmlspecialchars($a['node_id'])?></td>
                <td><?=htmlspecialchars($a['type'])?></td>
                <td><?=htmlspecialchars($a['value'])?></td>
                <td><?=htmlspecialchars($a['status'])?></td>
                <td><?=htmlspecialchars($a['created_at'])?></td>
              </tr>
            <?php endforeach; endif;?>
          </tbody>
        </table>
      </div>
    </main>
  </div>
</body>
</html>
