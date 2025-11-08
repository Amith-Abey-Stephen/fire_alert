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
  <link rel="stylesheet" href="/fire-alert/assets/css/theme.css">
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-red-950 to-slate-900 text-slate-100">
  <div class="flex">
    <?php $active = 'alerts'; include __DIR__ . '/sidebar.php'; ?>
    <main class="flex-1 p-6 max-w-6xl">
      <h1 class="text-2xl mb-4">All Alerts</h1>

      <?php if(empty($alerts)): ?>
        <div class="feature-card p-6 rounded-2xl text-center">
          <div class="text-4xl mb-3 gradient-text">📭</div>
          <div class="text-slate-400">No alerts recorded.</div>
        </div>
      <?php else: ?>
        <div class="space-y-3">
          <?php foreach($alerts as $a):
            $status = strtolower($a['status'] ?? '');
            if (strpos($status,'crit')!==false || strpos($status,'active')!==false) { $left = 'border-l-4 border-red-500'; $cardExtra='status-danger'; }
            elseif (strpos($status,'warn')!==false || strpos($status,'warning')!==false) { $left = 'border-l-4 border-amber-400'; $cardExtra='status-warning'; }
            else { $left = 'border-l-4 border-slate-600'; $cardExtra='status-success'; }
          ?>
          <div class="feature-card p-4 rounded-2xl flex items-start justify-between <?=$left?>">
            <div class="flex items-start gap-4">
              <div class="text-2xl"><?php $t=strtolower($a['type']??''); if(strpos($t,'smoke')!==false) echo '💨'; elseif(strpos($t,'temp')!==false) echo '🌡️'; else echo '⚠️'; ?></div>
              <div>
                <div class="font-semibold text-white"><?=htmlspecialchars($a['type'])?> <span class="text-slate-400">· <?=htmlspecialchars($a['node_id'])?></span></div>
                <div class="text-slate-300 text-sm mt-1">Value: <?=htmlspecialchars($a['value'])?></div>
                <div class="text-slate-400 text-xs mt-2"><?=htmlspecialchars($a['created_at'])?></div>
              </div>
            </div>
            <div class="flex flex-col items-end gap-3">
              <div class="<?=$cardExtra?> text-sm font-medium px-3 py-1 rounded-full"><?=htmlspecialchars($a['status'])?></div>
              <div class="flex gap-2">
                <a href="/fire-alert/public/alert_view.php?id=<?=htmlspecialchars($a['id'])?>" class="btn-primary px-3 py-1">View</a>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

    </main>
  </div>
  <script src="/fire-alert/assets/js/main.js"></script>
</body>
</html>
