<?php
require_once __DIR__ . '/../../src/lib/auth.php';
require_once __DIR__ . '/../../src/lib/db.php';
require_role('admin');
$config = require __DIR__ . '/../../src/config.php';
$pdo = getPDO();
$err = '';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
  $action = $_POST['action'] ?? '';
  $id = $_POST['id'] ?? null;
  if ($id){
    if ($action === 'approve_request' || $action === 'reject_request'){
      // For now, approving or rejecting simply removes the request from the queue.
      $d = $pdo->prepare('DELETE FROM profile_requests WHERE id = :id');
      try {
        $d->execute(['id'=>$id]);
        $msg = $action === 'approve_request' ? 'Request approved.' : 'Request rejected.';
        header('Location: /fire-alert/public/admin/profile_requests.php?msg=' . urlencode($msg));
        exit;
      } catch (PDOException $e){
        $err = 'Action failed: ' . $e->getMessage();
      }
    }
  }
}

$reqs = $pdo->query('SELECT * FROM profile_requests ORDER BY created_at DESC')->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Profile Requests - <?=$config['APP_NAME']?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-900 text-slate-100">
  <div class="flex">
    <?php $active = 'requests'; include __DIR__ . '/sidebar.php'; ?>
    <main class="flex-1 p-8">
      <h1 class="text-2xl mb-4">Profile Requests</h1>
      <div class="mb-4 text-sm text-slate-300"><?php if($err): ?><span class="text-red-400"><?=htmlspecialchars($err)?></span><?php elseif(!empty($_GET['msg'])): ?><span class="text-green-300"><?=htmlspecialchars($_GET['msg'])?></span><?php endif;?></div>
      <div class="grid gap-4">
        <?php if (empty($reqs)): ?>
          <div class="p-6 bg-white/5 rounded text-slate-300">No profile requests found.</div>
        <?php else: ?>
          <?php foreach($reqs as $r): ?>
            <div class="p-4 bg-white/5 rounded">
              <div class="flex items-center justify-between">
                <div class="font-semibold"><?=htmlspecialchars($r['username'])?> — <?=htmlspecialchars($r['email'])?></div>
                <div>
                  <button class="px-3 py-1 bg-slate-700 rounded viewReqBtn" data-id="<?=intval($r['id'])?>" data-username="<?=htmlspecialchars($r['username'],ENT_QUOTES)?>" data-email="<?=htmlspecialchars($r['email'],ENT_QUOTES)?>" data-changes="<?=htmlspecialchars($r['requested_changes'],ENT_QUOTES)?>">View</button>
                </div>
              </div>
              <div class="text-sm mt-2 truncate">Requested: <?=htmlspecialchars($r['requested_changes'])?></div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </main>
  </div>
</body>
</html>

<!-- Modal for viewing/approving/rejecting requests -->
<div id="reqModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 hidden">
  <div class="bg-slate-800 p-6 rounded w-full max-w-2xl">
    <div class="flex items-center justify-between mb-4">
      <h2 class="text-xl font-semibold">Profile Request</h2>
      <button id="closeReqModal" class="text-slate-200">✕</button>
    </div>
    <div id="reqContent" class="space-y-2">
      <div><strong>User:</strong> <span id="reqUser"></span></div>
      <div><strong>Email:</strong> <span id="reqEmail"></span></div>
      <div><strong>Changes:</strong></div>
      <pre id="reqChanges" class="whitespace-pre-wrap bg-slate-700 p-3 rounded"></pre>
    </div>
    <div class="mt-4 flex items-center justify-end space-x-2">
      <form method="post" id="approveForm" class="m-0">
        <input type="hidden" name="action" value="approve_request">
        <input type="hidden" name="id" id="approveId" value="">
        <button type="submit" class="px-4 py-2 bg-green-600 rounded">Approve</button>
      </form>
      <form method="post" id="rejectForm" class="m-0">
        <input type="hidden" name="action" value="reject_request">
        <input type="hidden" name="id" id="rejectId" value="">
        <button type="submit" class="px-4 py-2 bg-red-600 rounded">Reject</button>
      </form>
      <button id="cancelReq" class="px-4 py-2 bg-slate-600 rounded">Cancel</button>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
  var modal = document.getElementById('reqModal');
  var close = document.getElementById('closeReqModal');
  var cancel = document.getElementById('cancelReq');
  var reqUser = document.getElementById('reqUser');
  var reqEmail = document.getElementById('reqEmail');
  var reqChanges = document.getElementById('reqChanges');
  var approveId = document.getElementById('approveId');
  var rejectId = document.getElementById('rejectId');

  function openModal(){ modal.classList.remove('hidden'); }
  function closeModal(){ modal.classList.add('hidden'); }

  document.querySelectorAll('.viewReqBtn').forEach(function(b){
    b.addEventListener('click', function(){
      var id = b.getAttribute('data-id');
      var username = b.getAttribute('data-username');
      var email = b.getAttribute('data-email');
      var changes = b.getAttribute('data-changes');
      reqUser.textContent = username;
      reqEmail.textContent = email;
      reqChanges.textContent = changes;
      approveId.value = id;
      rejectId.value = id;
      openModal();
    });
  });
  if (close) close.addEventListener('click', closeModal);
  if (cancel) cancel.addEventListener('click', closeModal);
  document.addEventListener('click', function(e){ if (modal && !e.target.closest('#reqModal .bg-slate-800')) closeModal(); });
});
</script>
