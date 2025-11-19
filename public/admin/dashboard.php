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
          <div class="text-sm text-slate-400 mb-4">Nodes (live)</div>
          <div id="nodesList" class="text-slate-400 text-sm">Loading node statuses...</div>
          <div class="mt-4 text-sm text-slate-400">Realtime alerts:</div>
          <div id="adminAlertsContainer" class="mt-2"></div>
        </div>
      </div>

    </main>
    <script src="/fire-alert/assets/js/main.js"></script>
    <!-- Firebase realtime client (replace firebaseConfig with your project config) -->
    <script type="module">
      const firebaseConfig = {
        // paste your firebase web config here
      };
      if (Object.keys(firebaseConfig).length > 0) {
        import('https://www.gstatic.com/firebasejs/9.22.1/firebase-app.js').then(({ initializeApp }) => {
          import('https://www.gstatic.com/firebasejs/9.22.1/firebase-database.js').then(dbMod => {
            const app = initializeApp(firebaseConfig);
            const db = dbMod.getDatabase(app);
            // subscribe to all nodes and show basic last_seen/status
            const nodesRef = dbMod.ref(db, 'nodes');
            dbMod.onValue(nodesRef, snap => {
              const v = snap.val() || {};
              const list = document.getElementById('nodesList');
              if (!list) return;
              list.innerHTML = '';
              Object.keys(v).forEach(k => {
                const s = v[k].sensors || {};
                const last = s.last_seen || '-';
                const flame = s.flame ? '🔥' : '';
                const line = document.createElement('div');
                line.className = 'py-1';
                line.innerHTML = `<strong>${k}</strong> — ${last} ${flame}`;
                list.appendChild(line);
              });
            });

            // listen for any new alerts under nodes/* and add to admin alerts container
            // We'll attach a child listener at /nodes and then for each child watch alerts
            dbMod.onValue(dbMod.ref(db, 'nodes'), snap => {
              const nodes = snap.val() || {};
              const container = document.getElementById('adminAlertsContainer');
              if (!container) return;
              container.innerHTML = '';
              Object.keys(nodes).forEach(nodeId => {
                const alerts = nodes[nodeId].alerts || {};
                Object.keys(alerts).forEach(aid => {
                  const a = alerts[aid];
                  const el = document.createElement('div');
                  el.className = 'feature-card p-2 mb-2';
                  el.innerHTML = `<div class="flex justify-between"><div><strong>${a.type}</strong> <small class="text-slate-400">${a.created_at}</small></div><div class="px-2 py-1 rounded-full ${a.level==='critical'?'status-danger':'status-warning'}">${a.level}</div></div><div class="text-sm mt-1">Node: ${nodeId} • Value: ${a.value}</div>`;
                  container.prepend(el);
                });
              });
            });
          });
        });
      }
      else {
        // Polling fallback: request all nodes from server proxy
        const proxyUrl = '/fire-alert/public/api/all_nodes.php';
        const renderNodes = (nodes) => {
          const list = document.getElementById('nodesList');
          if (!list) return;
          list.innerHTML = '';
          Object.keys(nodes || {}).forEach(k => {
            const s = nodes[k].sensors || {};
            const last = s.last_seen || '-';
            const flame = s.flame ? '🔥' : '';
            const line = document.createElement('div');
            line.className = 'py-1';
            line.innerHTML = `<strong>${k}</strong> — ${last} ${flame}`;
            list.appendChild(line);
          });
        };

        const renderAlerts = (nodes) => {
          const container = document.getElementById('adminAlertsContainer');
          if (!container) return;
          container.innerHTML = '';
          Object.keys(nodes || {}).forEach(nodeId => {
            const alerts = nodes[nodeId].alerts || {};
            Object.keys(alerts).forEach(aid => {
              const a = alerts[aid];
              const el = document.createElement('div');
              el.className = 'feature-card p-2 mb-2';
              el.innerHTML = `<div class="flex justify-between"><div><strong>${a.type}</strong> <small class="text-slate-400">${a.created_at}</small></div><div class="px-2 py-1 rounded-full ${a.level==='critical'?'status-danger':'status-warning'}">${a.level}</div></div><div class="text-sm mt-1">Node: ${nodeId} • Value: ${a.value}</div>`;
              container.prepend(el);
            });
          });
        };

        const update = async () => {
          try {
            const res = await fetch(proxyUrl);
            if (!res.ok) return;
            const nodes = await res.json();
            renderNodes(nodes);
            renderAlerts(nodes);
          } catch (e) { console.error('admin proxy error', e); }
        };

        update();
        setInterval(update, 10000);
      }
    </script>
  </div>
</body>
</html>
