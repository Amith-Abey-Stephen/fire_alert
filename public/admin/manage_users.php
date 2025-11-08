<?php
require_once __DIR__ . '/../../src/lib/auth.php';
require_once __DIR__ . '/../../src/lib/db.php';
require_role('admin');
$config = require __DIR__ . '/../../src/config.php';
$pdo = getPDO();
$err = '';
$msg = '';
// ensure $action is defined to avoid warnings when referenced later
$action = $_POST['action'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
  if ($action === 'create_user'){
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';
    $assigned_node = trim($_POST['assigned_node'] ?? '') ?: null;

    if ($email === '' || $password === ''){
      $err = 'Email and password are required.';
    } else {
      // admins cannot be assigned nodes
      if ($role === 'admin') $assigned_node = null;
      // check existing email
      $s = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
      $s->execute(['email'=>$email]);
      if ($s->fetch()){
        $err = 'A user with that email already exists.';
      } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $ins = $pdo->prepare('INSERT INTO users (username,email,password,role,assigned_node) VALUES (:username,:email,:password,:role,:assigned_node)');
        try {
          $ins->execute(['username'=>$username,'email'=>$email,'password'=>$hash,'role'=>$role,'assigned_node'=>$assigned_node]);
          // If an assigned node was provided, clear previous assignments and set node contact
          if ($assigned_node) {
            $clear = $pdo->prepare('UPDATE users SET assigned_node = NULL WHERE assigned_node = :nid');
            $clear->execute(['nid' => $assigned_node]);
            $assign = $pdo->prepare('UPDATE users SET assigned_node = :nid WHERE email = :email LIMIT 1');
            $assign->execute(['nid' => $assigned_node, 'email' => $email]);
            $updateNode = $pdo->prepare('UPDATE nodes SET contact_email = :email WHERE node_id = :nid');
            $updateNode->execute(['email' => $email, 'nid' => $assigned_node]);
          }
          header('Location: /fire-alert/public/admin/manage_users.php?msg=' . urlencode('User created.'));
          exit;
        } catch (PDOException $e){
          $err = 'Insert failed: ' . $e->getMessage();
        }
      }
    }
  }
}

  // handle update and delete
  if ($action === 'update_user'){
    $id = intval($_POST['id'] ?? 0);
    $username = trim($_POST['username'] ?? '');
    $role = $_POST['role'] ?? 'user';
    $assigned_node = trim($_POST['assigned_node'] ?? '') ?: null;
    if ($id <= 0){ $err = 'Invalid user id.'; }
    else {
      // admins cannot be assigned nodes
      if ($role === 'admin') $assigned_node = null;
      // if assigning a node, clear other users assigned to it
      try {
        $pdo->beginTransaction();
        if ($assigned_node){
          $clear = $pdo->prepare('UPDATE users SET assigned_node = NULL WHERE assigned_node = :nid AND id != :id');
          $clear->execute(['nid'=>$assigned_node,'id'=>$id]);
          // update nodes.contact_email
          $updateNode = $pdo->prepare('UPDATE nodes SET contact_email = (SELECT email FROM users WHERE id = :id) WHERE node_id = :nid');
          $updateNode->execute(['id'=>$id,'nid'=>$assigned_node]);
        }
        $upd = $pdo->prepare('UPDATE users SET username = :username, role = :role, assigned_node = :assigned_node WHERE id = :id');
        $upd->execute(['username'=>$username,'role'=>$role,'assigned_node'=>$assigned_node,'id'=>$id]);
        $pdo->commit();
        header('Location: /fire-alert/public/admin/manage_users.php?msg=' . urlencode('User updated.'));
        exit;
      } catch (PDOException $e){
        $pdo->rollBack();
        $err = 'Update failed: ' . $e->getMessage();
      }
    }
  }
  if ($action === 'delete_user'){
    $id = intval($_POST['id'] ?? 0);
    if ($id > 0){
      try {
        $del = $pdo->prepare('DELETE FROM users WHERE id = :id');
        $del->execute(['id'=>$id]);
        header('Location: /fire-alert/public/admin/manage_users.php?msg=' . urlencode('User deleted.'));
        exit;
      } catch (PDOException $e){
        $err = 'Delete failed: ' . $e->getMessage();
      }
    }
  }

$users = $pdo->query('SELECT id,username,email,role,assigned_node FROM users')->fetchAll();
// If ?edit= is present, load user for editing
$edit_user = null;
if (isset($_GET['edit']) && $_GET['edit'] !== ''){
  $e_stmt = $pdo->prepare('SELECT id,username,email,role,assigned_node FROM users WHERE id = :id LIMIT 1');
  $e_stmt->execute(['id'=>$_GET['edit']]);
  $edit_user = $e_stmt->fetch();
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Manage Users - <?=$config['APP_NAME']?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-900 text-slate-100">
  <div class="flex">
    <?php $active = 'users'; include __DIR__ . '/sidebar.php'; ?>
    <main class="flex-1 p-8">
      <h1 class="text-2xl mb-4">Manage Users</h1>
      <div class="mb-4 flex items-center justify-between">
        <div>
          <button id="createUserBtn" class="px-4 py-2 bg-green-600 rounded">Create New User</button>
        </div>
        <div class="text-sm text-slate-300"><?php if($err): ?><span class="text-red-400"><?=htmlspecialchars($err)?></span><?php elseif(!empty($_GET['msg'])): ?><span class="text-green-300"><?=htmlspecialchars($_GET['msg'])?></span><?php endif;?></div>
      </div>

      <!-- Create User Modal -->
      <div id="createUserModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 hidden">
        <div class="bg-slate-800 p-6 rounded w-full max-w-md">
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-semibold">Create New User</h2>
            <button id="closeCreateModalBtn" class="text-slate-200">✕</button>
          </div>
          <form method="post" id="createUserForm" class="space-y-4">
            <input type="hidden" name="action" value="create_user">
            <div>
              <label class="block text-sm text-slate-300">Username</label>
              <input name="username" id="username" class="w-full p-2 rounded bg-slate-700 text-white" />
            </div>
            <div>
              <label class="block text-sm text-slate-300">Email <span class="text-red-400">*</span></label>
              <input name="email" id="email" type="email" required class="w-full p-2 rounded bg-slate-700 text-white" />
            </div>
            <div>
              <label class="block text-sm text-slate-300">Password <span class="text-red-400">*</span></label>
              <input name="password" id="password" type="password" required class="w-full p-2 rounded bg-slate-700 text-white" />
            </div>
            <div>
              <label class="block text-sm text-slate-300">Role</label>
              <select name="role" id="role" class="w-full p-2 rounded bg-slate-700 text-white">
                <option value="user">User</option>
                <option value="admin">Admin</option>
              </select>
            </div>
            <div>
              <label class="block text-sm text-slate-300">Assigned Node (optional)</label>
              <input name="assigned_node" id="assigned_node" class="w-full p-2 rounded bg-slate-700 text-white" />
              <p class="text-xs text-slate-500 mt-1">Admins cannot be assigned nodes. Leave blank for admins.</p>
            </div>
            <div class="flex items-center justify-end space-x-2">
              <button type="button" id="cancelCreateBtn" class="px-4 py-2 rounded bg-slate-600">Cancel</button>
              <button type="submit" class="px-4 py-2 rounded bg-green-600">Create</button>
            </div>
            <div id="createModalError" class="text-sm text-red-400 hidden"></div>
          </form>
        </div>
      </div>
      <div class="bg-white/5 p-4 rounded">
        <table class="w-full text-sm">
          <thead class="text-left text-slate-300"><tr><th>Username</th><th>Email</th><th>Role</th><th>Assigned Node</th><th>Actions</th></tr></thead>
          <tbody>
            <?php foreach($users as $u): ?>
            <tr class="border-b border-white/5">
              <td><?=htmlspecialchars($u['username'] ?? '')?></td>
              <td><?=htmlspecialchars($u['email'])?></td>
              <td><?=htmlspecialchars($u['role'])?></td>
              <td><?php if(($u['role'] ?? '') === 'admin') { echo '<span class="text-slate-400">—</span>'; } else { echo htmlspecialchars($u['assigned_node'] ?? '-'); } ?></td>
              <td>
                <?php if(($u['role'] ?? '') === 'admin'): ?>
                  <button class="px-2 py-1 rounded bg-slate-600 text-slate-400 cursor-not-allowed" title="Admins cannot be assigned to nodes">Edit</button>
                <?php else: ?>
                  <a href="?edit=<?=urlencode($u['id'])?>" class="px-2 py-1 bg-yellow-600 rounded">Edit</a>
                <?php endif; ?>
                <form method="post" class="inline-block m-0">
                  <input type="hidden" name="action" value="delete_user">
                  <input type="hidden" name="id" value="<?=htmlspecialchars($u['id'])?>">
                  <button type="submit" class="px-2 py-1 bg-red-600 rounded">Delete</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- Edit User Modal -->
      <div id="editUserModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 hidden">
        <div class="bg-slate-800 p-6 rounded w-full max-w-md">
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-semibold">Edit User</h2>
            <button id="closeEditUserBtn" class="text-slate-200">✕</button>
          </div>
          <form method="post" id="editUserForm" class="space-y-4">
            <input type="hidden" name="action" value="update_user">
            <input type="hidden" name="id" id="edit_user_id">
            <div>
              <label class="block text-sm text-slate-300">Username</label>
              <input name="username" id="edit_username" class="w-full p-2 rounded bg-slate-700 text-white" />
            </div>
            <div>
              <label class="block text-sm text-slate-300">Email</label>
              <input name="email" id="edit_email" readonly class="w-full p-2 rounded bg-slate-700 text-white opacity-75" />
            </div>
            <div>
              <label class="block text-sm text-slate-300">Role</label>
              <select name="role" id="edit_role" class="w-full p-2 rounded bg-slate-700 text-white">
                <option value="user">User</option>
                <option value="admin">Admin</option>
              </select>
            </div>
            <div>
              <label class="block text-sm text-slate-300">Assigned Node</label>
              <input name="assigned_node" id="edit_assigned_node" class="w-full p-2 rounded bg-slate-700 text-white" />
            </div>
            <div class="flex items-center justify-end space-x-2">
              <button type="button" id="cancelEditUserBtn" class="px-4 py-2 rounded bg-slate-600">Cancel</button>
              <button type="submit" class="px-4 py-2 rounded bg-amber-600">Update User</button>
            </div>
            <div id="editUserError" class="text-sm text-red-400 hidden"></div>
          </form>
        </div>
      </div>
    </main>
  </div>
</body>
</html>

<script>
document.addEventListener('DOMContentLoaded', function(){
  var createBtn = document.getElementById('createUserBtn');
  var modal = document.getElementById('createUserModal');
  var closeBtn = document.getElementById('closeCreateModalBtn');
  var cancelBtn = document.getElementById('cancelCreateBtn');
  var form = document.getElementById('createUserForm');
  var err = document.getElementById('createModalError');

  function open(){ modal.classList.remove('hidden'); }
  function close(){ modal.classList.add('hidden'); if(err){ err.classList.add('hidden'); err.textContent = ''; } form.reset(); }

  if (createBtn) createBtn.addEventListener('click', function(e){ e.preventDefault(); open(); });
  if (closeBtn) closeBtn.addEventListener('click', function(e){ e.preventDefault(); close(); });
  if (cancelBtn) cancelBtn.addEventListener('click', function(e){ e.preventDefault(); close(); });

  if (form){
    form.addEventListener('submit', function(e){
      var email = form.querySelector('input[name="email"]').value.trim();
      var pw = form.querySelector('input[name="password"]').value;
      var role = form.querySelector('select[name="role"]').value;
      if (!email || !pw){
        e.preventDefault();
        if (err){ err.textContent = 'Email and password are required.'; err.classList.remove('hidden'); }
        return false;
      }
      if (role === 'admin'){
        // clear assigned_node to avoid accidental assignment
        var an = form.querySelector('input[name="assigned_node"]'); if (an) an.value = '';
      }
      // allow submit
    });
  }
});
</script>
<?php if (!empty($edit_user)): ?>
<script>
document.addEventListener('DOMContentLoaded', function(){
  try {
    var editModal = document.getElementById('editUserModal');
    var id = <?= json_encode($edit_user['id']) ?>;
    var username = <?= json_encode($edit_user['username']) ?>;
    var email = <?= json_encode($edit_user['email']) ?>;
    var role = <?= json_encode($edit_user['role']) ?>;
    var assigned = <?= json_encode($edit_user['assigned_node']) ?>;
    var idField = document.getElementById('edit_user_id');
    var usernameField = document.getElementById('edit_username');
    var emailField = document.getElementById('edit_email');
    var roleField = document.getElementById('edit_role');
    var assignedField = document.getElementById('edit_assigned_node');
    if (idField) idField.value = id;
    if (usernameField) usernameField.value = username || '';
    if (emailField) emailField.value = email || '';
    if (roleField) roleField.value = role || 'user';
    if (assignedField) assignedField.value = assigned || '';
    if (editModal) editModal.classList.remove('hidden');
  } catch(e){ console.error(e); }
});
</script>
<?php endif; ?>
