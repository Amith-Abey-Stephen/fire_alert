<?php
// public/user/request_access.php
require_once __DIR__ . '/../../src/lib/auth.php';
require_once __DIR__ . '/../../src/lib/db.php';
require_role('user');
$pdo = getPDO();
session_start();
$user = current_user();

if ($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: /fire-alert/public/user/nodes.php');
    exit;
}

$csrf = $_POST['csrf'] ?? '';
if (empty($csrf) || !isset($_SESSION['csrf']) || $csrf !== $_SESSION['csrf']){
    header('Location: /fire-alert/public/user/nodes.php?msg=' . urlencode('Invalid request'));
    exit;
}

$node_id = trim($_POST['node_id'] ?? '');
$node_id = $node_id === '' ? null : $node_id;
$message = trim($_POST['message'] ?? '');

// prevent duplicate pending request by same user for same node
$stmt = $pdo->prepare('SELECT COUNT(*) FROM profile_requests WHERE user_id = :uid AND node_id <=> :nid AND status = "pending"');
$stmt->execute(['uid' => $user['id'], 'nid' => $node_id]);
if ($stmt->fetchColumn() > 0){
    header('Location: /fire-alert/public/user/nodes.php?msg=' . urlencode('You already have a pending request for that node.'));
    exit;
}

$ins = $pdo->prepare('INSERT INTO profile_requests (username,email,requested_changes, created_at) VALUES (:username, :email, :changes, NOW())');
try {
    $ins->execute([
        'username' => $user['email'] ?? $user['id'],
        'email' => $user['email'] ?? '',
        'changes' => ($node_id ? "Request access to node: {$node_id}. " : 'General access request. ') . $message,
    ]);
    header('Location: /fire-alert/public/user/nodes.php?msg=' . urlencode('Request submitted'));
    exit;
} catch (PDOException $e){
    header('Location: /fire-alert/public/user/nodes.php?msg=' . urlencode('Request failed: ' . $e->getMessage()));
    exit;
}
