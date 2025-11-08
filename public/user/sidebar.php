<?php
// public/user/sidebar.php
// Expects $active to be set to one of: 'dashboard','nodes','alerts','profile','request_access'
$active = $active ?? '';
function link_class($is){
    return $is ? 'block py-2 px-3 rounded bg-slate-700' : 'block py-2 px-3 rounded hover:bg-slate-700';
}
?>
<aside class="w-64 bg-slate-800 p-6 min-h-screen">
  <div class="text-2xl font-bold text-red-400 mb-6">🔥 FireAlert</div>
  <nav class="space-y-2">
    <a href="/fire-alert/public/user/dashboard.php" class="<?=link_class($active==='dashboard')?>">Dashboard</a>
    <a href="/fire-alert/public/user/nodes.php" class="<?=link_class($active==='nodes')?>">Node Info</a>
    <a href="/fire-alert/public/user/alerts.php" class="<?=link_class($active==='alerts')?>">Alerts</a>
    <a href="/fire-alert/public/user/profile.php" class="<?=link_class($active==='profile')?>">Profile</a>
    <!-- <a href="/fire-alert/public/user/request_access.php" class="<?=link_class($active==='request_access')?>">Request Access</a> -->
    <a href="/fire-alert/public/logout.php" class="block py-2 px-3 rounded hover:bg-slate-700">Logout</a>
  </nav>
</aside>
