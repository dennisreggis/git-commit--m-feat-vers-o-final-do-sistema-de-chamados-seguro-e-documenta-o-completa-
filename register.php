<?php
// register.php
require_once 'config/database.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $senha_confirm = $_POST['senha_confirm'] ?? '';

    if (empty($nome) || empty($email) || empty($senha) || empty($senha_confirm)) {
        $_SESSION['mensagem'] = "Preencha todos os campos obrigatórios.";
    } elseif ($senha !== $senha_confirm) {
        $_SESSION['mensagem'] = "As senhas não coincidem.";
    } elseif (strlen($senha) < 6) {
        $_SESSION['mensagem'] = "A senha deve ter pelo menos 6 caracteres.";
    } else {
        // Verifica se e-mail já existe
        $stmtCheck = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmtCheck->execute([$email]);
        
        if ($stmtCheck->rowCount() > 0) {
            $_SESSION['mensagem'] = "Este e-mail já está cadastrado.";
        } else {
            // RF01 e RS01: Hash da senha e forçar perfil de funcionário
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            
            try {
                $stmt = $pdo->prepare("INSERT INTO users (nome, email, password_hash, perfil) VALUES (?, ?, ?, 'funcionario')");
                $stmt->execute([$nome, $email, $hash]);
                
                $_SESSION['mensagem'] = "Cadastro realizado com sucesso! Faça o login.";
                header("Location: login.php");
                exit;
            } catch (PDOException $e) {
                $_SESSION['mensagem'] = "Erro ao cadastrar. Tente novamente.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - Sistema de Chamados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="card-header bg-success text-white text-center">
                        <h4>Cadastro de Funcionário</h4>
                    </div>
                    <div class="card-body">
                        <?php if(isset($_SESSION['mensagem'])): ?>
                            <div class="alert alert-warning">
                                <?= htmlspecialchars($_SESSION['mensagem']); unset($_SESSION['mensagem']); ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="register.php">
                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome Completo</label>
                                <input type="text" name="nome" id="nome" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">E-mail Corporativo</label>
                                <input type="email" name="email" id="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="senha" class="form-label">Senha</label>
                                <input type="password" name="senha" id="senha" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="senha_confirm" class="form-label">Confirme a Senha</label>
                                <input type="password" name="senha_confirm" id="senha_confirm" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Cadastrar</button>
                        </form>
                        <div class="mt-3 text-center">
                            <a href="login.php">Já tem conta? Voltar ao login.</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>