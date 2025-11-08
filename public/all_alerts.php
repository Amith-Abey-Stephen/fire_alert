<?php
// public/all_alerts.php
require_once __DIR__ . '/../src/lib/auth.php';
require_once __DIR__ . '/../src/lib/db.php';
require_role('admin'); // Only admins can view all alerts; adjust if needed
$config = require __DIR__ . '/../src/config.php';
$pdo = getPDO();

// Load nodes for filter dropdown
$nodes_list = $pdo->query('SELECT node_id FROM nodes ORDER BY node_id')->fetchAll(PDO::FETCH_COLUMN);

// Filters from GET
$filter_node = $_GET['node_id'] ?? null;
$filter_status = $_GET['status'] ?? null;
$filter_type = $_GET['type'] ?? null;
$filter_from = $_GET['from'] ?? null; // YYYY-MM-DD
$filter_to = $_GET['to'] ?? null; // YYYY-MM-DD

// Build query with optional filters
$where = [];
$params = [];
if ($filter_node) {
  $where[] = 'node_id = :nid';
  $params['nid'] = $filter_node;
}
if ($filter_status) {
  $where[] = 'status = :status';
  $params['status'] = $filter_status;
}
if ($filter_type) {
  $where[] = 'type LIKE :type';
  $params['type'] = '%' . $filter_type . '%';
}
if ($filter_from) {
  // allow partial validation; assume YYYY-MM-DD
  $where[] = 'created_at >= :from';
  $params['from'] = $filter_from . ' 00:00:00';
}
if ($filter_to) {
  $where[] = 'created_at <= :to';
  $params['to'] = $filter_to . ' 23:59:59';
}

$sql = 'SELECT * FROM alerts';
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= ' ORDER BY created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$alerts = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Alerts - <?=htmlspecialchars($config['APP_NAME'])?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/fire-alert/assets/css/theme.css">
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-red-950 to-slate-900 text-slate-100">
  <div class="flex">
    <?php $active = 'alerts'; include __DIR__ . '/admin/sidebar.php'; ?>

    <main class="flex-1 p-6 max-w-6xl">
      <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-semibold">Alerts <?php if($filter_node) echo '- ' . htmlspecialchars($filter_node); ?></h1>
        <div>
          <button id="openFilterBtn" class="px-3 py-2 rounded btn-primary">Filter</button>
          <a href="/fire-alert/public/all_alerts.php" class="ml-2 px-3 py-2 rounded btn-secondary">Clear</a>
        </div>
      </div>

      <?php if (empty($alerts)): ?>
        <div class="feature-card p-6 rounded-2xl text-center">
          <div class="text-4xl mb-3 gradient-text">🔍</div>
          <div class="text-slate-400">No alerts found.</div>
          <div class="mt-4"><a href="/fire-alert/public/admin/manage_nodes.php" class="btn-primary">Manage Nodes</a></div>
        </div>
      <?php else: ?>
        <div class="space-y-4">
          <?php foreach($alerts as $a):
            // determine visual style by status
            $status = strtolower($a['status'] ?? '');
            $left = 'bg-slate-700'; $statusLabel = htmlspecialchars($a['status']);
            if (strpos($status,'crit')!==false || strpos($status,'active')!==false) { $left = 'border-l-4 border-red-500'; $cardExtra='status-danger'; }
            elseif (strpos($status,'warn')!==false || strpos($status,'warning')!==false) { $left = 'border-l-4 border-amber-400'; $cardExtra='status-warning'; }
            else { $left = 'border-l-4 border-slate-600'; $cardExtra='status-success'; }
          ?>
          <div class="feature-card p-4 rounded-2xl flex items-start justify-between <?=$left?>">
            <div class="flex items-start gap-4">
              <div class="text-2xl"><?php
                // small icon based on type
                $t = strtolower($a['type'] ?? '');
                if (strpos($t,'smoke')!==false) echo '💨'; elseif (strpos($t,'temp')!==false) echo '🌡️'; else echo '⚠️';
              ?></div>
              <div>
                <div class="font-semibold text-white"><?=htmlspecialchars($a['type'])?> — <span class="text-slate-400 text-sm"><?=htmlspecialchars($a['node_id'])?></span></div>
                <div class="text-slate-300 text-sm mt-1">Value: <span class="font-medium"><?=htmlspecialchars($a['value'])?></span></div>
                <div class="text-slate-400 text-xs mt-2"><?=htmlspecialchars($a['created_at'])?></div>
              </div>
            </div>
            <div class="flex flex-col items-end gap-3">
              <div class="<?=$cardExtra?> text-sm font-medium px-3 py-1 rounded-full"><?=
                htmlspecialchars($a['status'])
              ?></div>
              <div class="flex gap-2">
                <form method="post" action="/fire-alert/public/mark_read.php">
                  <input type="hidden" name="id" value="<?=htmlspecialchars($a['id'])?>">
                  <button class="btn-secondary px-3 py-1" type="submit">Mark Read</button>
                </form>
                <a href="/fire-alert/public/alert_view.php?id=<?=htmlspecialchars($a['id'])?>" class="btn-primary px-3 py-1">View</a>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <p class="mt-4"><a href="/fire-alert/public/admin/manage_nodes.php" class="text-sky-400">Back to Manage Nodes</a></p>

      <!-- Filter Modal -->
      <div id="filterModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 hidden" role="dialog" aria-modal="true" aria-labelledby="filterTitle">
        <div class="glass-effect p-6 rounded w-full max-w-lg">
          <div class="flex items-center justify-between mb-4">
            <h2 id="filterTitle" class="text-xl font-semibold">Filter Alerts</h2>
            <button id="closeFilterBtn" data-close class="text-slate-200" aria-label="Close">✕</button>
          </div>
          <form method="get" id="filterForm" class="space-y-4">
            <div>
              <label class="text-sm text-slate-300">Node</label>
              <select name="node_id" class="w-full p-2 rounded input-field">
                <option value="">All nodes</option>
                <?php foreach($nodes_list as $nid): ?>
                  <option value="<?=htmlspecialchars($nid)?>" <?php if($filter_node===$nid) echo 'selected';?>><?=htmlspecialchars($nid)?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label class="text-sm text-slate-300">Status</label>
              <select name="status" class="w-full p-2 rounded input-field">
                <option value="">Any</option>
                <option value="new" <?php if($filter_status==='new') echo 'selected';?>>new</option>
                <option value="ack" <?php if($filter_status==='ack') echo 'selected';?>>ack</option>
                <option value="resolved" <?php if($filter_status==='resolved') echo 'selected';?>>resolved</option>
              </select>
            </div>
            <div>
              <label class="text-sm text-slate-300">Type (contains)</label>
              <input name="type" value="<?=htmlspecialchars($filter_type)?>" class="w-full p-2 rounded input-field" />
            </div>
            <div class="flex space-x-2">
              <div class="flex-1">
                <label class="text-sm text-slate-300">From</label>
                <input name="from" type="date" value="<?=htmlspecialchars($filter_from)?>" class="w-full p-2 rounded input-field" />
              </div>
              <div class="flex-1">
                <label class="text-sm text-slate-300">To</label>
                <input name="to" type="date" value="<?=htmlspecialchars($filter_to)?>" class="w-full p-2 rounded input-field" />
              </div>
            </div>
            <div class="flex items-center justify-end space-x-2">
              <button type="button" id="cancelFilterBtn" data-close class="px-3 py-2 rounded btn-secondary" aria-label="Cancel">Cancel</button>
              <button type="submit" class="px-3 py-2 rounded btn-primary">Apply Filters</button>
            </div>
          </form>
        </div>
      </div>
    </main>
  </div>
  <script src="/fire-alert/assets/js/main.js"></script>
</body>
</html>
<script>
document.addEventListener('DOMContentLoaded', function(){
  var openBtn = document.getElementById('openFilterBtn');
  var modal = document.getElementById('filterModal');
  var closeBtn = document.getElementById('closeFilterBtn');
  var cancelBtn = document.getElementById('cancelFilterBtn');

  function open(){ if(modal) modal.classList.remove('hidden'); }
  function close(){ if(modal) modal.classList.add('hidden'); }

  if (openBtn) openBtn.addEventListener('click', function(e){ e.preventDefault(); open(); });
  if (closeBtn) closeBtn.addEventListener('click', function(e){ e.preventDefault(); close(); });
  if (cancelBtn) cancelBtn.addEventListener('click', function(e){ e.preventDefault(); close(); });
  // close modal on outside click
  document.addEventListener('click', function(e){ if (!e.target.closest('#filterModal .bg-slate-800') && !e.target.closest('#openFilterBtn')){ if(modal) modal.classList.add('hidden'); } });
});
</script>
