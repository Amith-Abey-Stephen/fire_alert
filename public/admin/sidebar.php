<?php
// public/admin/sidebar.php
// Reusable admin sidebar. Pages should set $active = 'dashboard'|'nodes'|'users'|'alerts'|'requests' before including.
$active = $active ?? '';
function _link_class($name, $active){
    if ($name === $active) return 'block py-2 px-3 rounded bg-gradient-to-r from-amber-500 to-orange-500 text-slate-900 font-semibold';
    return 'block py-2 px-3 rounded hover:bg-white/5 transition-colors';
}
?>
<aside class="w-72 bg-slate-900 p-6 min-h-screen border-r border-white/6">
  <div class="flex items-center gap-3 mb-6">
    <div class="h-12 w-12 bg-gradient-to-br from-amber-400 to-red-500 rounded-xl flex items-center justify-center text-2xl logo-glow">🔥</div>
    <div>
      <div class="text-lg font-semibold gradient-text">FireGuard IoT</div>
      <div class="text-xs text-slate-400">Admin</div>
    </div>
  </div>
  <nav class="space-y-2">
    <a href="/fire-alert/public/admin/dashboard.php" class="<?=_link_class('dashboard',$active)?>">Dashboard</a>
    <a href="/fire-alert/public/admin/manage_nodes.php" class="<?=_link_class('nodes',$active)?>">Manage Nodes</a>
    <a href="/fire-alert/public/admin/manage_users.php" class="<?=_link_class('users',$active)?>">Manage Users</a>
    <a href="/fire-alert/public/all_alerts.php" class="<?=_link_class('alerts',$active)?>">All Alerts</a>
    <a href="/fire-alert/public/admin/profile_requests.php" class="<?=_link_class('requests',$active)?>">Profile Requests</a>
    <a href="/fire-alert/public/logout.php" class="block py-2 px-3 rounded hover:bg-white/5">Logout</a>
  </nav>
</aside>
