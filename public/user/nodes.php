<?php
require_once __DIR__ . '/../../src/lib/auth.php';
require_once __DIR__ . '/../../src/lib/firebase.php';
require_once __DIR__ . '/../../src/lib/db.php';
require_role('user');
$config = require __DIR__ . '/../../src/config.php';

$pdo = getPDO();
// fetch nodes assigned to current user only
$user = current_user();
$assigned = $user['assigned_node'] ?? null;
if ($assigned){
  $stmt = $pdo->prepare('SELECT node_id, location, contact_email, backup_email FROM nodes WHERE node_id = :nid');
  $stmt->execute(['nid' => $assigned]);
  $nodes = $stmt->fetchAll();
} else {
  // no assigned node — return empty list
  $nodes = [];
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Nodes - <?=$config['APP_NAME']?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/fire-alert/assets/css/theme.css">
</head>
  </head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-red-950 to-slate-900 text-slate-100">
  <div class="flex">
    <?php $active = 'nodes'; require __DIR__ . '/sidebar.php'; ?>
    <main class="flex-1 p-6 max-w-7xl">
      <h2 class="text-2xl mb-4 font-extrabold">Nodes</h2>
      <div class="p-4 feature-card overflow-auto">
        <?php if (empty($nodes)): ?>
          <div class="text-center py-12 text-slate-300">
            <div class="text-3xl mb-4">No nodes assigned</div>
            <p class="mb-4">You don't have any nodes assigned to your account. Request access to a node below.</p>
            <button id="requestAccessBtn" class="btn-primary">Request Access</button>
          </div>
        <?php else: ?>
          <table class="w-full table-auto text-sm">
            <thead class="text-left text-slate-300">
              <tr><th>Node ID</th><th>Location</th><th>Contact</th><th>Status</th><th>Last Seen</th><th>Readings</th></tr>
            </thead>
            <tbody>
              <?php foreach($nodes as $n):
                $s = get_node_sensors($n['node_id']);
                $status = ($s && isset($s['last_seen'])) ? '🟢 Online' : '⚪ Offline';
                $last = $s['last_seen'] ?? '-';
              ?>
              <tr class="hover:bg-white/3">
                <td><?=htmlspecialchars($n['node_id'])?></td>
                <td><?=htmlspecialchars($n['location'])?></td>
                <td><?=htmlspecialchars($n['contact_email'])?></td>
                <td><?=$status?></td>
                <td><?=$last?></td>
                <td><?php if($s): ?>LPG: <?=htmlspecialchars($s['lpg'] ?? '-')?> ppm<br>Temp: <?=htmlspecialchars($s['temp'] ?? '-')?>°C<?php else: ?>-<?php endif;?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>

      <!-- Request Access Modal -->
      <div id="requestModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 hidden" role="dialog" aria-modal="true" aria-labelledby="reqTitle">
        <div class="glass-effect p-6 rounded w-full max-w-md">
          <div class="flex items-center justify-between mb-4">
            <h2 id="reqTitle" class="text-xl font-semibold">Request Access to a Node</h2>
            <button id="closeRequestModal" data-close class="text-slate-200" aria-label="Close">✕</button>
          </div>
          <form method="post" action="/fire-alert/public/user/request_access.php" id="requestForm" class="space-y-4">
            <div>
              <label class="block text-sm text-slate-300">Node (optional)</label>
              <select name="node_id" class="input-field w-full">
                <option value="">Request access to any node</option>
                <?php
                // load available nodes for selection
                $all_nodes = $pdo->query('SELECT node_id,location FROM nodes ORDER BY node_id')->fetchAll();
                foreach($all_nodes as $an):
                ?>
                  <option value="<?=htmlspecialchars($an['node_id'])?>"><?=htmlspecialchars($an['node_id'] . ' — ' . ($an['location'] ?? ''))?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label class="block text-sm text-slate-300">Message (reason)</label>
              <textarea name="message" class="input-field w-full" rows="4" placeholder="Why do you need access?"></textarea>
            </div>
            <input type="hidden" name="csrf" value="<?=htmlspecialchars($_SESSION['csrf'] ?? ($_SESSION['csrf'] = bin2hex(random_bytes(16))))?>">
            <div class="flex items-center justify-end space-x-2">
              <button type="button" id="cancelRequestBtn" class="btn-secondary">Cancel</button>
              <button type="submit" class="btn-primary">Submit Request</button>
            </div>
            <div id="requestError" class="text-sm text-red-400 hidden"></div>
          </form>
        </div>
      </div>
      <script src="/fire-alert/assets/js/main.js"></script>
      <script>
      document.addEventListener('DOMContentLoaded', function(){
        var btn = document.getElementById('requestAccessBtn');
        var modal = document.getElementById('requestModal');
        var close = document.getElementById('closeRequestModal');
        var cancel = document.getElementById('cancelRequestBtn');
        var form = document.getElementById('requestForm');
        var err = document.getElementById('requestError');
        function open(){ if(modal) modal.classList.remove('hidden'); var fd = modal.querySelector('button[type="submit"]'); if(fd) fd.focus(); }
        function closeModal(){ if(modal) modal.classList.add('hidden'); if(err){ err.classList.add('hidden'); err.textContent = ''; } form.reset(); }
        if (btn) btn.addEventListener('click', function(e){ e.preventDefault(); open(); });
        if (close) close.addEventListener('click', function(e){ e.preventDefault(); closeModal(); });
        if (cancel) cancel.addEventListener('click', function(e){ e.preventDefault(); closeModal(); });
        if (form) form.addEventListener('submit', function(e){ var msg = form.querySelector('textarea[name="message"]').value.trim(); if (msg.length < 3){ e.preventDefault(); if(err){ err.textContent = 'Please provide a short reason.'; err.classList.remove('hidden'); } return false; } });
      });
      </script>
    </main>
  </div>
</body>
</html>
