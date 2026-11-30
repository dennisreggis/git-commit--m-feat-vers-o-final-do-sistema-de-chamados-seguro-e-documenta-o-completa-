<?php
// logout.php
session_start();
// RS08: Invalidação da sessão no logout
session_unset();
session_destroy();

// Garante que o cookie de sessão também seja apagado
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

header("Location: login.php");
exit;
?>