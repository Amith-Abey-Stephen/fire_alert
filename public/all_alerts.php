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
</head>
<body class="min-h-screen bg-slate-900 text-slate-100">
  <div class="flex">
    <aside class="w-72 bg-gradient-to-b from-red-800 to-slate-800 p-6 min-h-screen">
      <div class="text-2xl font-bold text-white mb-6">🔥 FireAlert</div>
      <nav class="space-y-2 mb-6">
        <a href="/fire-alert/public/admin/dashboard.php" class="block py-2 px-3 rounded">Dashboard</a>
        <a href="/fire-alert/public/admin/manage_nodes.php" class="block py-2 px-3 rounded">Manage Nodes</a>
        <a href="/fire-alert/public/admin/manage_users.php" class="block py-2 px-3 rounded">Manage Users</a>
        <a href="/fire-alert/public/all_alerts.php" class="block py-2 px-3 rounded bg-red-700">All Alerts</a>
        <a href="/fire-alert/public/admin/profile_requests.php" class="block py-2 px-3 rounded">Profile Requests</a>
        <a href="/fire-alert/public/logout.php" class="block py-2 px-3 rounded">Logout</a>
      </nav>
    </aside>

    <main class="flex-1 p-6 max-w-6xl">
      <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-semibold">Alerts <?php if($filter_node) echo '- ' . htmlspecialchars($filter_node); ?></h1>
        <div>
          <button id="openFilterBtn" class="px-3 py-2 rounded bg-amber-600">Filter</button>
          <a href="/fire-alert/public/all_alerts.php" class="ml-2 px-3 py-2 rounded bg-slate-600">Clear</a>
        </div>
      </div>
      <div class="bg-white/5 p-4 rounded">
        <table class="w-full text-sm">
          <thead class="text-left text-slate-300"><tr><th>ID</th><th>Node</th><th>Type</th><th>Value</th><th>Status</th><th>Created</th></tr></thead>
          <tbody>
            <?php if (empty($alerts)): ?>
              <tr><td colspan="6" class="text-slate-400 p-4">No alerts found.</td></tr>
            <?php else: foreach($alerts as $a): ?>
              <tr class="border-b border-white/5">
                <td><?=htmlspecialchars($a['id'])?></td>
                <td><?=htmlspecialchars($a['node_id'])?></td>
                <td><?=htmlspecialchars($a['type'])?></td>
                <td><?=htmlspecialchars($a['value'])?></td>
                <td><?=htmlspecialchars($a['status'])?></td>
                <td><?=htmlspecialchars($a['created_at'])?></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
      <p class="mt-4"><a href="/fire-alert/public/admin/manage_nodes.php" class="text-sky-400">Back to Manage Nodes</a></p>

      <!-- Filter Modal -->
      <div id="filterModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 hidden">
        <div class="bg-slate-800 p-6 rounded w-full max-w-lg">
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-semibold">Filter Alerts</h2>
            <button id="closeFilterBtn" class="text-slate-200">✕</button>
          </div>
          <form method="get" id="filterForm" class="space-y-4">
            <div>
              <label class="text-sm text-slate-300">Node</label>
              <select name="node_id" class="w-full p-2 rounded bg-slate-700 text-white">
                <option value="">All nodes</option>
                <?php foreach($nodes_list as $nid): ?>
                  <option value="<?=htmlspecialchars($nid)?>" <?php if($filter_node===$nid) echo 'selected';?>><?=htmlspecialchars($nid)?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label class="text-sm text-slate-300">Status</label>
              <select name="status" class="w-full p-2 rounded bg-slate-700 text-white">
                <option value="">Any</option>
                <option value="new" <?php if($filter_status==='new') echo 'selected';?>>new</option>
                <option value="ack" <?php if($filter_status==='ack') echo 'selected';?>>ack</option>
                <option value="resolved" <?php if($filter_status==='resolved') echo 'selected';?>>resolved</option>
              </select>
            </div>
            <div>
              <label class="text-sm text-slate-300">Type (contains)</label>
              <input name="type" value="<?=htmlspecialchars($filter_type)?>" class="w-full p-2 rounded bg-slate-700 text-white" />
            </div>
            <div class="flex space-x-2">
              <div class="flex-1">
                <label class="text-sm text-slate-300">From</label>
                <input name="from" type="date" value="<?=htmlspecialchars($filter_from)?>" class="w-full p-2 rounded bg-slate-700 text-white" />
              </div>
              <div class="flex-1">
                <label class="text-sm text-slate-300">To</label>
                <input name="to" type="date" value="<?=htmlspecialchars($filter_to)?>" class="w-full p-2 rounded bg-slate-700 text-white" />
              </div>
            </div>
            <div class="flex items-center justify-end space-x-2">
              <button type="button" id="cancelFilterBtn" class="px-3 py-2 rounded bg-slate-600">Cancel</button>
              <button type="submit" class="px-3 py-2 rounded bg-amber-600">Apply Filters</button>
            </div>
          </form>
        </div>
      </div>
    </main>
  </div>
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
