<?php
require_once __DIR__ . '/../../src/lib/auth.php';
require_once __DIR__ . '/../../src/lib/db.php';
require_once __DIR__ . '/../../src/lib/firebase.php';
require_role('admin');
$config = require __DIR__ . '/../../src/config.php';
$pdo = getPDO();

// Handle POST actions: add_node, delete_node
$err = '';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
  $action = $_POST['action'] ?? '';
  if ($action === 'add_node'){
    $node_id = trim($_POST['node_id'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $contact = trim($_POST['contact_email'] ?? '');
    $backup = trim($_POST['backup_email'] ?? '');
    if ($node_id === ''){
      $err = 'Node ID is required.';
    } else {
      $stmt = $pdo->prepare('INSERT INTO nodes (node_id,location,contact_email,backup_email) VALUES (:nid,:loc,:c,:b)');
      try {
        $stmt->execute(['nid'=>$node_id,'loc'=>$location,'c'=>$contact,'b'=>$backup]);
        // If a contact email was provided, assign this node to that user and clear previous assignments
        if ($contact) {
          // clear this node from any other users
          $clear = $pdo->prepare('UPDATE users SET assigned_node = NULL WHERE assigned_node = :nid');
          $clear->execute(['nid' => $node_id]);
          // assign to the user with this email (if exists)
          $assign = $pdo->prepare('UPDATE users SET assigned_node = :nid WHERE email = :email LIMIT 1');
          $assign->execute(['nid' => $node_id, 'email' => $contact]);
        }
        // Redirect to avoid resubmission (POST-Redirect-GET)
        header('Location: /fire-alert/public/admin/manage_nodes.php?msg=' . urlencode("Node {$node_id} added."));
        exit;
      } catch (PDOException $e){
        $err = 'Insert failed: ' . $e->getMessage();
      }
    }
  } elseif ($action === 'delete_node'){
    $node_id = $_POST['node_id'] ?? '';
    if ($node_id){
      $stmt = $pdo->prepare('DELETE FROM nodes WHERE node_id = :nid');
      try {
        $stmt->execute(['nid'=>$node_id]);
        header('Location: /fire-alert/public/admin/manage_nodes.php?msg=' . urlencode("Node {$node_id} deleted."));
        exit;
      } catch (PDOException $e){
        $err = 'Delete failed: ' . $e->getMessage();
      }
    }
  } elseif ($action === 'update_node'){
    $node_id = trim($_POST['node_id'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $contact = trim($_POST['contact_email'] ?? '');
    $backup = trim($_POST['backup_email'] ?? '');
    if ($node_id === ''){
      $err = 'Node ID is required for update.';
    } else {
      $stmt = $pdo->prepare('UPDATE nodes SET location = :loc, contact_email = :c, backup_email = :b WHERE node_id = :nid');
      try {
        $stmt->execute(['nid'=>$node_id,'loc'=>$location,'c'=>$contact,'b'=>$backup]);
        // Sync assignment: clear previous assignments for this node and assign to selected contact
        if ($contact) {
          $clear = $pdo->prepare('UPDATE users SET assigned_node = NULL WHERE assigned_node = :nid');
          $clear->execute(['nid' => $node_id]);
          $assign = $pdo->prepare('UPDATE users SET assigned_node = :nid WHERE email = :email LIMIT 1');
          $assign->execute(['nid' => $node_id, 'email' => $contact]);
        } else {
          // if no contact selected, remove assignment of this node from any user
          $clear = $pdo->prepare('UPDATE users SET assigned_node = NULL WHERE assigned_node = :nid');
          $clear->execute(['nid' => $node_id]);
        }
        header('Location: /fire-alert/public/admin/manage_nodes.php?msg=' . urlencode("Node {$node_id} updated."));
        exit;
      } catch (PDOException $e){
        $err = 'Update failed: ' . $e->getMessage();
      }
    }
  }
}

// If ?edit= is present, load the node for editing
$edit_node = null;
if (isset($_GET['edit']) && $_GET['edit'] !== ''){
  $e_stmt = $pdo->prepare('SELECT node_id,location,contact_email,backup_email FROM nodes WHERE node_id = :nid LIMIT 1');
  $e_stmt->execute(['nid'=>$_GET['edit']]);
  $edit_node = $e_stmt->fetch();
}

$nodes = $pdo->query('SELECT node_id,location,contact_email,backup_email FROM nodes')->fetchAll();

// fetch users with role 'user' to populate contact dropdown
$users_for_contact = $pdo->query("SELECT id,username,email FROM users WHERE role = 'user' ORDER BY username")->fetchAll();

// Show message from redirect
if (isset($_GET['msg']) && $_GET['msg'] !== ''){
  $msg = $_GET['msg'];
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Manage Nodes - <?=$config['APP_NAME']?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/fire-alert/assets/css/theme.css">
</head>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-red-950 to-slate-900 text-slate-100">
  <div class="flex">
    <?php $active = 'nodes'; include __DIR__ . '/sidebar.php'; ?>
    <main class="flex-1 p-6 max-w-7xl">
      <h1 class="text-2xl mb-4 font-extrabold">Manage Nodes</h1>
      <div class="mb-4 flex items-center justify-between">
        <div>
          <button id="addNodeBtn" class="btn-primary">Add Node</button>
        </div>
        <div class="text-sm text-slate-300"><?php if($err): ?><span class="status-danger"><?=htmlspecialchars($err)?></span><?php elseif($msg): ?><span class="status-success"><?=htmlspecialchars($msg)?></span><?php endif;?></div>
      </div>

      <!-- Add Node Modal -->
      <div id="addNodeModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 hidden" role="dialog" aria-modal="true" aria-labelledby="addNodeTitle">
        <div class="glass-effect p-6 rounded w-full max-w-lg">
          <div class="flex items-center justify-between mb-4">
            <h2 id="addNodeTitle" class="text-xl font-semibold">Add New Node</h2>
            <button id="closeModalBtn" data-close class="text-slate-200" aria-label="Close">✕</button>
          </div>
          <form method="post" id="addNodeForm" class="space-y-4">
            <input type="hidden" name="action" value="add_node">
            <div>
              <label class="block text-sm text-slate-300">Node ID <span class="text-red-400">*</span></label>
              <input name="node_id" id="node_id" required class="input-field w-full" />
            </div>
            <div>
              <label class="block text-sm text-slate-300">Location</label>
              <input name="location" id="location" class="input-field w-full" />
            </div>
            <div>
              <label class="block text-sm text-slate-300">Contact Email <span class="text-red-400">*</span> </label>
              <select name="contact_email" id="contact_email" required class="input-field w-full">
                <?php foreach($users_for_contact as $u): ?>
                  <option value="<?=htmlspecialchars($u['email'])?>"><?=htmlspecialchars($u['username'] . ' <' . $u['email'] . '>')?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label class="block text-sm text-slate-300">Backup Email</label>
              <input name="backup_email" id="backup_email" type="email" class="input-field w-full" />
            </div>
            <div class="flex items-center justify-end space-x-2">
              <button type="button" id="cancelBtn" class="btn-secondary">Cancel</button>
              <button type="submit" class="btn-primary">Create Node</button>
            </div>
            <div id="modalError" class="text-sm text-red-400 hidden"></div>
          </form>
        </div>
      </div>

        <!-- Edit Node Modal -->
        <div id="editNodeModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 hidden" role="dialog" aria-modal="true" aria-labelledby="editNodeTitle">
          <div class="glass-effect p-6 rounded w-full max-w-lg">
            <div class="flex items-center justify-between mb-4">
              <h2 id="editNodeTitle" class="text-xl font-semibold">Edit Node</h2>
              <button id="closeEditModalBtn" data-close class="text-slate-200" aria-label="Close">✕</button>
            </div>
            <form method="post" id="editNodeForm" class="space-y-4">
              <input type="hidden" name="action" value="update_node">
              <div>
                <label class="block text-sm text-slate-300">Node ID</label>
                <input name="node_id" id="edit_node_id" readonly class="input-field w-full" />
              </div>
              <div>
                <label class="block text-sm text-slate-300">Location</label>
                <input name="location" id="edit_location" class="input-field w-full" />
              </div>
              <div>
                <label class="block text-sm text-slate-300">Contact Email</label>
                <select name="contact_email" id="edit_contact_email" class="input-field w-full">
                  <option value="">-- select contact --</option>
                  <?php foreach($users_for_contact as $u): ?>
                    <option value="<?=htmlspecialchars($u['email'])?>" <?php if(!empty($edit_node) && ($edit_node['contact_email'] ?? '') === $u['email']) echo 'selected';?>><?=htmlspecialchars($u['username'] . ' <' . $u['email'] . '>')?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div>
                <label class="block text-sm text-slate-300">Backup Email</label>
                <input name="backup_email" id="edit_backup_email" type="email" class="input-field w-full" />
              </div>
              <div class="flex items-center justify-end space-x-2">
                <button type="button" id="cancelEditBtn" class="btn-secondary">Cancel</button>
                <button type="submit" class="btn-primary">Update Node</button>
              </div>
              <div id="editModalError" class="text-sm text-red-400 hidden"></div>
            </form>
          </div>
        </div>
      <div class="bg-white/5 p-4 rounded feature-card">
        <table class="w-full text-sm">
          <thead class="text-left text-slate-300"><tr><th>Node ID</th><th>Location</th><th>Contact</th><th>Readings</th><th>Actions</th></tr></thead>
          <tbody>
            <?php foreach($nodes as $n): $s = get_node_sensors($n['node_id']); ?>
            <tr class="border-b border-white/5">
              <td><?=htmlspecialchars($n['node_id'])?></td>
              <td><?=htmlspecialchars($n['location'])?></td>
              <td><?=htmlspecialchars($n['contact_email'])?></td>
              <td><?php if($s): ?>LPG: <?=$s['lpg'] ?? '-';?>, Temp: <?=$s['temp'] ?? '-';?><?php else: ?>-<?php endif;?></td>
              <td>
                <div class="inline-block relative">
                  <button class="px-2 py-1 bg-slate-700 rounded optionsBtn" data-node="<?=htmlspecialchars($n['node_id'])?>">Options ▾</button>
                  <div class="absolute right-0 mt-2 hidden glass-effect p-2 rounded shadow-lg optionsMenu">
                    <a href="manage_nodes.php?edit=<?=urlencode($n['node_id'])?>" class="block px-3 py-1 text-slate-100">Edit</a>
                    <a href="/fire-alert/public/all_alerts.php?node_id=<?=urlencode($n['node_id'])?>" class="block px-3 py-1 text-slate-100">View Alerts</a>
                    <form method="post" class="m-0">
                      <input type="hidden" name="action" value="delete_node">
                      <input type="hidden" name="node_id" value="<?=htmlspecialchars($n['node_id'])?>">
                      <button type="submit" class="w-full text-left px-3 py-1 text-red-400">Delete</button>
                    </form>
                  </div>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <script src="/fire-alert/assets/js/main.js"></script>
    </main>
  </div>
</body>
</html>

<script>
// Toggle add node modal (simple inline modal using prompt fallback)
document.addEventListener('DOMContentLoaded', function(){
  var addBtn = document.getElementById('addNodeBtn');
  var modal = document.getElementById('addNodeModal');
  var closeModalBtn = document.getElementById('closeModalBtn');
  var cancelBtn = document.getElementById('cancelBtn');
  var addForm = document.getElementById('addNodeForm');
  var modalError = document.getElementById('modalError');
  var editModal = document.getElementById('editNodeModal');
  var closeEditModalBtn = document.getElementById('closeEditModalBtn');
  var cancelEditBtn = document.getElementById('cancelEditBtn');
  var editForm = document.getElementById('editNodeForm');
  var editModalError = document.getElementById('editModalError');

  function openModal(){
    modal.classList.remove('hidden');
    // focus first input
    var first = modal.querySelector('input[name="node_id"]');
    if (first) first.focus();
  }
  function closeModal(){
    modal.classList.add('hidden');
    modalError.classList.add('hidden');
    modalError.textContent = '';
    addForm.reset();
  }

  function openEditModal(){
    if (!editModal) return;
    editModal.classList.remove('hidden');
  }
  function closeEditModal(){
    if (!editModal) return;
    editModal.classList.add('hidden');
    if (editModalError) editModalError.classList.add('hidden');
    if (editModalError) editModalError.textContent = '';
    if (editForm) editForm.reset();
  }

  if (addBtn){
    addBtn.addEventListener('click', function(e){ e.preventDefault(); openModal(); });
  }
  if (closeModalBtn){ closeModalBtn.addEventListener('click', function(e){ e.preventDefault(); closeModal(); }); }
  if (cancelBtn){ cancelBtn.addEventListener('click', function(e){ e.preventDefault(); closeModal(); }); }
  if (closeEditModalBtn){ closeEditModalBtn.addEventListener('click', function(e){ e.preventDefault(); closeEditModal(); }); }
  if (cancelEditBtn){ cancelEditBtn.addEventListener('click', function(e){ e.preventDefault(); closeEditModal(); }); }

  addForm.addEventListener('submit', function(e){
    var nid = addForm.querySelector('input[name="node_id"]').value.trim();
    if (!nid){
      e.preventDefault();
      modalError.textContent = 'Node ID is required.';
      modalError.classList.remove('hidden');
      return false;
    }
    // let the form submit to the server
  });

  if (editForm){
    editForm.addEventListener('submit', function(e){
      var nid = editForm.querySelector('input[name="node_id"]').value.trim();
      if (!nid){
        e.preventDefault();
        if (editModalError){ editModalError.textContent = 'Node ID is required.'; editModalError.classList.remove('hidden'); }
        return false;
      }
      // allow submit
    });
  }

  // Toggle options dropdowns
  document.querySelectorAll('.optionsBtn').forEach(function(btn){
    btn.addEventListener('click', function(e){
      e.preventDefault();
      var menu = btn.parentElement.querySelector('.optionsMenu');
      if (!menu) return;
      menu.classList.toggle('hidden');
    });
  });
  // close menus when clicking outside
  document.addEventListener('click', function(e){
    if (!e.target.closest('.inline-block')){
      document.querySelectorAll('.optionsMenu').forEach(function(m){ m.classList.add('hidden'); });
    }
  });
});
// If server requested opening edit modal, prefill and open it
<?php if (!empty($edit_node)): ?>
document.addEventListener('DOMContentLoaded', function(){
  try {
    var editModal = document.getElementById('editNodeModal');
    var id = <?= json_encode($edit_node['node_id']) ?>;
    var loc = <?= json_encode($edit_node['location']) ?>;
    var contact = <?= json_encode($edit_node['contact_email']) ?>;
    var backup = <?= json_encode($edit_node['backup_email']) ?>;
    var idField = document.getElementById('edit_node_id');
    var locField = document.getElementById('edit_location');
    var contactField = document.getElementById('edit_contact_email');
    var backupField = document.getElementById('edit_backup_email');
    if (idField) idField.value = id;
    if (locField) locField.value = loc || '';
    if (contactField) contactField.value = contact || '';
    if (backupField) backupField.value = backup || '';
    if (editModal) editModal.classList.remove('hidden');
  } catch(e){ console.error(e); }
});
<?php endif; ?>
</script>
