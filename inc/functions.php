<?php
require_once __DIR__.'/db.php';

function fetchQuestions(){
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT id, text FROM questions WHERE status = true ORDER BY order_no ASC');
    $stmt->execute();
    return $stmt->fetchAll();
}

function sanitize($s){
    return htmlspecialchars(trim($s), ENT_QUOTES, 'UTF-8');
}

function isAdminLogged(){
    session_start();
    return isset($_SESSION['admin_user']);
}

function requireAdmin(){
    session_start();
    if (!isset($_SESSION['admin_user'])) {
        header('Location: login.php');
        exit;
    }
}
