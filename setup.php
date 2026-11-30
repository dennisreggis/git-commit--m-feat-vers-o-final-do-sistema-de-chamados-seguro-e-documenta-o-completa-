<?php
// setup.php - Execute apenas uma vez e depois exclua este arquivo!
$host = 'localhost';
$dbname = 'sistema_chamados';
$user = 'root'; // Ajuste para seu usuário do banco
$pass = '';     // Ajuste para sua senha do banco

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. Criar Usuários Iniciais (Senha padrão: senha123)
    $senhaPadrao = password_hash('senha123', PASSWORD_DEFAULT);
    
    $stmtUsers = $pdo->prepare("INSERT INTO users (nome, email, password_hash, perfil) VALUES (?, ?, ?, ?)");
    
    // Inserindo Administrador
    $stmtUsers->execute(['Roberto', 'roberto@empresa.com', $senhaPadrao, 'admin']);
    $adminId = $pdo->lastInsertId();
    
    // Inserindo Funcionários
    $stmtUsers->execute(['Carlos', 'carlos@empresa.com', $senhaPadrao, 'funcionario']);
    $carlosId = $pdo->lastInsertId();
    
    $stmtUsers->execute(['Mariana', 'mariana@empresa.com', $senhaPadrao, 'funcionario']);
    $marianaId = $pdo->lastInsertId();

    // 2. Criar Chamados de Exemplo
    $stmtTickets = $pdo->prepare("INSERT INTO tickets (user_id, titulo, descricao, categoria, prioridade, status) VALUES (?, ?, ?, ?, ?, ?)");
    
    // Chamados do Carlos
    $stmtTickets->execute([$carlosId, 'Impressora indisponível', 'A impressora do RH não liga.', 'hardware', 'alta', 'Pendente']);
    $stmtTickets->execute([$carlosId, 'Instalação de software', 'Preciso do pacote Office.', 'software', 'baixa', 'Resolvido']);
    
    // Chamados da Mariana
    $stmtTickets->execute([$marianaId, 'Falha de conexão', 'Wi-fi caindo toda hora.', 'rede', 'media', 'Em atendimento']);
    $stmtTickets->execute([$marianaId, 'Computador lento', 'Máquina travando ao abrir o Chrome.', 'hardware', 'media', 'Pendente']);

    echo "Banco de dados populado com sucesso! Usuários criados: roberto@empresa.com (admin), carlos@empresa.com e mariana@empresa.com (funcionários). A senha para todos é: <b>senha123</b>.<br><b>Aviso de Segurança:</b> Exclua este arquivo agora.";

} catch (PDOException $e) {
    die("Erro ao conectar ou inserir dados: " . $e->getMessage());
}
?>