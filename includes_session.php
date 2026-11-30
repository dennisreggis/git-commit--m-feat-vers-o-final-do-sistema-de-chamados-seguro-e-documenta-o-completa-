<?php
// includes/session.php
session_start();

// Redireciona se não estiver logado (RS02)
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['mensagem'] = "Acesso negado. Por favor, faça login.";
        header("Location: login.php");
        exit;
    }
}

// Verifica se o usuário é administrador (RS03)
function requireAdmin() {
    requireLogin();
    if ($_SESSION['user_perfil'] !== 'admin') {
        $_SESSION['mensagem'] = "Acesso restrito a administradores.";
        header("Location: index.php");
        exit;
    }
}
?>