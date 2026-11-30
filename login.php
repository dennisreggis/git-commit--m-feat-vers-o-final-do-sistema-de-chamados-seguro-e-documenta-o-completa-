<?php
// login.php
require_once 'config/database.php';
session_start();

// Se já estiver logado, redireciona para o painel
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        $_SESSION['mensagem'] = "Preencha todos os campos.";
    } else {
        $stmt = $pdo->prepare("SELECT id, nome, password_hash, perfil FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // RS01: Validação de hash
        if ($user && password_verify($senha, $user['password_hash'])) {
            // RS08: Prevenção de Session Fixation
            session_regenerate_id(true);
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nome'] = $user['nome'];
            $_SESSION['user_perfil'] = $user['perfil'];
            
            header("Location: index.php");
            exit;
        } else {
            $_SESSION['mensagem'] = "Credenciais inválidas."; // Mensagem genérica por segurança
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema de Chamados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>Acesso ao Sistema</h4>
                    </div>
                    <div class="card-body">
                        <?php if(isset($_SESSION['mensagem'])): ?>
                            <div class="alert alert-warning">
                                <?= htmlspecialchars($_SESSION['mensagem']); unset($_SESSION['mensagem']); ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="login.php">
                            <div class="mb-3">
                                <label for="email" class="form-label">E-mail</label>
                                <input type="email" name="email" id="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="senha" class="form-label">Senha</label>
                                <input type="password" name="senha" id="senha" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Entrar</button>
                        </form>
                        <div class="mt-3 text-center">
                            <a href="register.php">Não tem conta? Cadastre-se.</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>