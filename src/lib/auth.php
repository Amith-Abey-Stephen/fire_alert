<?php
// src/lib/auth.php
require_once __DIR__ . '/db.php';

session_start();

function login_attempt(string $email, string $password){
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT id,email,password,role,assigned_node FROM users WHERE email = :email LIMIT 1');
    $stmt->execute(['email'=>$email]);
    $user = $stmt->fetch();
    // If no direct user found for this email, try to resolve it as a node contact/backup email
    if (!$user) {
        // Use distinct placeholder names because some PDO drivers
        // require unique parameter names when the same value appears twice
        $n = $pdo->prepare('SELECT node_id FROM nodes WHERE contact_email = :email1 OR backup_email = :email2 LIMIT 1');
        $n->execute(['email1' => $email, 'email2' => $email]);
        $node = $n->fetch();
        if ($node) {
            // find user assigned to that node
            $u2 = $pdo->prepare('SELECT id,email,password,role,assigned_node FROM users WHERE assigned_node = :nid LIMIT 1');
            $u2->execute(['nid' => $node['node_id']]);
            $user = $u2->fetch() ?: null;
        }
    }

    if (!$user) return false;

    if (password_verify($password, $user['password'])){
        // set session
        $_SESSION['user'] = [
            'id' => $user['id'],
            'email' => $user['email'],
            'role' => $user['role'],
            'assigned_node' => $user['assigned_node'] ?? null,
        ];
        return true;
    }
    return false;
}

function require_role($role){
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== $role){
        header('Location: /fire-alert/public/login.php');
        exit;
    }
}

function require_login(){
    if (!isset($_SESSION['user'])){
        header('Location: /fire-alert/public/login.php');
        exit;
    }
}

function logout(){
    session_unset();
    session_destroy();
}

function current_user(){
    return $_SESSION['user'] ?? null;
}
