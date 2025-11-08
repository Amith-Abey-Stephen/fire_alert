<?php
// public/user/profile.php
require_once __DIR__ . '/../../src/lib/auth.php';
require_once __DIR__ . '/../../src/lib/db.php';
require_role('user');
$config = require __DIR__ . '/../../src/config.php';
$pdo = getPDO();

$user = current_user();
$assigned = $user['assigned_node'] ?? null;
$node = null;
$err = '';
$msg = '';

if ($assigned){
    $stmt = $pdo->prepare('SELECT node_id, location, contact_email, backup_email FROM nodes WHERE node_id = :nid LIMIT 1');
    $stmt->execute(['nid' => $assigned]);
    $node = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $action = $_POST['action'] ?? '';
    if ($action === 'update_node'){
        if (!$assigned){
            $err = 'No node assigned.';
        } else {
            $location = trim($_POST['location'] ?? '');
            $backup = trim($_POST['backup_email'] ?? '');
            // Only allow updates for the node assigned to this user
            $u_stmt = $pdo->prepare('UPDATE nodes SET location = :loc, backup_email = :b WHERE node_id = :nid');
            try {
                $u_stmt->execute(['loc' => $location, 'b' => $backup, 'nid' => $assigned]);
                header('Location: /fire-alert/public/user/profile.php?msg=' . urlencode('Node updated.'));
                exit;
            } catch (PDOException $e){
                $err = 'Update failed: ' . $e->getMessage();
            }
        }
    }
}

if (isset($_GET['msg']) && $_GET['msg'] !== ''){
    $msg = $_GET['msg'];
}

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Profile - <?=htmlspecialchars($config['APP_NAME'])?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/fire-alert/assets/css/theme.css">
</head>
  </head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-red-950 to-slate-900 text-slate-100">
  <div class="flex">
    <?php $active = 'profile'; require __DIR__ . '/sidebar.php'; ?>
    <main class="flex-1 p-6 max-w-7xl">
      <h2 class="text-2xl mb-4 font-extrabold">Profile</h2>

      <?php if($err): ?><div class="mb-4 status-danger"><?=htmlspecialchars($err)?></div><?php elseif($msg): ?><div class="mb-4 status-success"><?=htmlspecialchars($msg)?></div><?php endif; ?>

      <div class="p-6 feature-card max-w-xl">
        <h3 class="text-lg mb-2">Account</h3>
        <div class="mb-4">Email: <strong><?=htmlspecialchars($user['email'] ?? '')?></strong></div>
        <div class="mb-6">Role: <strong><?=htmlspecialchars($user['role'] ?? '')?></strong></div>

        <h3 class="text-lg mb-2">Assigned Node</h3>
        <?php if (!$assigned): ?>
          <div class="text-slate-400">You have no node assigned. Request access from the administrator.</div>
        <?php else: ?>
          <?php if (!$node): ?>
            <div class="text-slate-400">Assigned node not found in database.</div>
          <?php else: ?>
            <form method="post" class="space-y-4">
              <input type="hidden" name="action" value="update_node">
              <div>
                <label class="block text-sm text-slate-300">Node ID</label>
                <input class="input-field w-full" readonly value="<?=htmlspecialchars($node['node_id'])?>">
              </div>
              <div>
                <label class="block text-sm text-slate-300">Contact Email</label>
                <input class="input-field w-full" readonly value="<?=htmlspecialchars($node['contact_email'])?>">
              </div>
              <div>
                <label class="block text-sm text-slate-300">Backup Email</label>
                <input name="backup_email" type="email" class="input-field w-full" value="<?=htmlspecialchars($node['backup_email'] ?? '')?>">
              </div>
              <div>
                <label class="block text-sm text-slate-300">Location</label>
                <input name="location" class="input-field w-full" value="<?=htmlspecialchars($node['location'] ?? '')?>">
              </div>
              <div class="flex justify-end">
                <button type="submit" class="btn-primary">Update</button>
              </div>
            </form>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </main>
  </div>

  <script src="/fire-alert/assets/js/main.js"></script>
</body>
</html>
