<?php
// public/admin/sidebar.php
// Reusable admin sidebar. Pages should set $active = 'dashboard'|'nodes'|'users'|'alerts'|'requests' before including.
$active = $active ?? '';
function _link_class($name, $active){
    return ($name === $active) ? 'block py-2 px-3 rounded bg-red-700' : 'block py-2 px-3 rounded';
}
?>
<aside class="w-72 bg-gradient-to-b from-red-800 to-slate-800 p-6 min-h-screen">
  <div class="text-2xl font-bold text-white mb-6">🔥 FireAlert</div>
  <nav class="space-y-2">
    <a href="/fire-alert/public/admin/dashboard.php" class="<?=_link_class('dashboard',$active)?>">Dashboard</a>
    <a href="/fire-alert/public/admin/manage_nodes.php" class="<?=_link_class('nodes',$active)?>">Manage Nodes</a>
    <a href="/fire-alert/public/admin/manage_users.php" class="<?=_link_class('users',$active)?>">Manage Users</a>
    <a href="/fire-alert/public/all_alerts.php" class="<?=_link_class('alerts',$active)?>">All Alerts</a>
    <a href="/fire-alert/public/admin/profile_requests.php" class="<?=_link_class('requests',$active)?>">Profile Requests</a>
    <a href="/fire-alert/public/logout.php" class="block py-2 px-3 rounded">Logout</a>
  </nav>
</aside>
