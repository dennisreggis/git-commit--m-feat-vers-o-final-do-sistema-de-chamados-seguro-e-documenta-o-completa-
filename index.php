<?php
// index.php
require_once 'config/database.php';
require_once 'includes/session.php';
requireLogin();

// Prevenção de XSS globalmente
function h($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// Geração do Token CSRF (RS07)
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$user_id = $_SESSION['user_id'];
$perfil = $_SESSION['user_perfil'];

// 1. Processamento de Ações POST (Criar, Editar, Excluir, Responder)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validação do Token CSRF (RS07)
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $_SESSION['mensagem'] = "Ação não autorizada (Erro CSRF).";
        header("Location: index.php");
        exit;
    }

    $acao = $_POST['acao'] ?? '';
    
    // Abrir Chamado
    if ($acao === 'criar' && $perfil === 'funcionario') {
        $titulo = trim($_POST['titulo'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $categoria = $_POST['categoria'] ?? '';
        $prioridade = $_POST['prioridade'] ?? '';

        if ($titulo && $descricao && $categoria && $prioridade) {
            $stmt = $pdo->prepare("INSERT INTO tickets (user_id, titulo, descricao, categoria, prioridade) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $titulo, $descricao, $categoria, $prioridade]);
            $_SESSION['mensagem'] = "Chamado aberto com sucesso!";
        }
    }
    
    // Editar Chamado (Funcionário só pode editar se for 'Pendente')
    if ($acao === 'editar' && $perfil === 'funcionario') {
        $ticket_id = $_POST['ticket_id'] ?? 0;
        $descricao = trim($_POST['descricao'] ?? '');
        
        // IDOR Prevention (RS06): Verifica se o chamado é dele E se está Pendente
        $stmtCheck = $pdo->prepare("SELECT id FROM tickets WHERE id = ? AND user_id = ? AND status = 'Pendente'");
        $stmtCheck->execute([$ticket_id, $user_id]);
        
        if ($stmtCheck->rowCount() > 0 && $descricao) {
            $stmtUpdate = $pdo->prepare("UPDATE tickets SET descricao = ? WHERE id = ?");
            $stmtUpdate->execute([$descricao, $ticket_id]);
            $_SESSION['mensagem'] = "Chamado atualizado.";
        } else {
            $_SESSION['mensagem'] = "Você não pode editar este chamado (IDOR bloqueado).";
        }
    }

    // Excluir Chamado
    if ($acao === 'excluir') {
        $ticket_id = $_POST['ticket_id'] ?? 0;
        
        if ($perfil === 'admin') {
            // Admin exclui qualquer um
            $stmtDel = $pdo->prepare("DELETE FROM tickets WHERE id = ?");
            $stmtDel->execute([$ticket_id]);
            $_SESSION['mensagem'] = "Chamado excluído pelo Administrador.";
        } else {
            // Funcionário só exclui o seu e se for pendente (IDOR RS06)
            $stmtDel = $pdo->prepare("DELETE FROM tickets WHERE id = ? AND user_id = ? AND status = 'Pendente'");
            $stmtDel->execute([$ticket_id, $user_id]);
            if ($stmtDel->rowCount() > 0) {
                $_SESSION['mensagem'] = "Chamado excluído.";
            } else {
                $_SESSION['mensagem'] = "Exclusão não autorizada.";
            }
        }
    }

    // Admin - Alterar Status e Responder
    if ($acao === 'responder' && $perfil === 'admin') {
        $ticket_id = $_POST['ticket_id'] ?? 0;
        $status = $_POST['status'] ?? 'Pendente';
        $resposta = trim($_POST['resposta'] ?? '');
        
        $stmtUpdate = $pdo->prepare("UPDATE tickets SET status = ?, resposta = ? WHERE id = ?");
        $stmtUpdate->execute([$status, $resposta, $ticket_id]);
        $_SESSION['mensagem'] = "Chamado atualizado pelo Administrador.";
    }

    header("Location: index.php");
    exit;
}

// 2. Painel de Acompanhamento (RF05) e Listagem
$indicadores = ['Pendente' => 0, 'Em atendimento' => 0, 'Resolvido' => 0];

if ($perfil === 'admin') {
    // Admin vê todos
    $stmtStats = $pdo->query("SELECT status, COUNT(*) as qtd FROM tickets GROUP BY status");
    $stmtList = $pdo->query("SELECT t.*, u.nome AS autor FROM tickets t JOIN users u ON t.user_id = u.id ORDER BY t.created_at DESC");
} else {
    // Funcionário vê os dele
    $stmtStats = $pdo->prepare("SELECT status, COUNT(*) as qtd FROM tickets WHERE user_id = ? GROUP BY status");
    $stmtStats->execute([$user_id]);
    
    $stmtList = $pdo->prepare("SELECT * FROM tickets WHERE user_id = ? ORDER BY created_at DESC");
    $stmtList->execute([$user_id]);
}

while ($row = $stmtStats->fetch(PDO::FETCH_ASSOC)) {
    $indicadores[$row['status']] = $row['qtd'];
}
$chamados = $stmtList->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel - Chamados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">Sistema de Chamados</a>
            <div class="d-flex">
                <span class="navbar-text me-3 text-white">Olá, <?= h($_SESSION['user_nome']) ?> (<?= h($perfil) ?>)</span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Sair</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php if(isset($_SESSION['mensagem'])): ?>
            <div class="alert alert-info">
                <?= h($_SESSION['mensagem']); unset($_SESSION['mensagem']); ?>
            </div>
        <?php endif; ?>

        <!-- RF05: Indicadores -->
        <div class="row mb-4 text-center">
            <div class="col-md-4">
                <div class="card bg-warning text-dark"><div class="card-body"><h5>Pendentes</h5><h2><?= $indicadores['Pendente'] ?></h2></div></div>
            </div>
            <div class="col-md-4">
                <div class="card bg-info text-white"><div class="card-body"><h5>Em Atendimento</h5><h2><?= $indicadores['Em atendimento'] ?></h2></div></div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white"><div class="card-body"><h5>Resolvidos</h5><h2><?= $indicadores['Resolvido'] ?></h2></div></div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Meus Chamados</h4>
            <?php if($perfil === 'funcionario'): ?>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCriar">Novo Chamado</button>
            <?php endif; ?>
        </div>

        <!-- Tabela de Chamados -->
        <table class="table table-striped table-bordered bg-white">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <?php if($perfil === 'admin') echo "<th>Autor</th>"; ?>
                    <th>Título</th>
                    <th>Prioridade</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($chamados as $c): ?>
                <tr>
                    <td><?= $c['id'] ?></td>
                    <?php if($perfil === 'admin') echo "<td>".h($c['autor'])."</td>"; ?>
                    <!-- RS05: Prevenção de XSS na saída HTML usando h() -->
                    <td><?= h($c['titulo']) ?></td>
                    <td>
                        <span class="badge bg-<?= $c['prioridade']=='alta' ? 'danger' : ($c['prioridade']=='media' ? 'warning' : 'secondary') ?>">
                            <?= ucfirst(h($c['prioridade'])) ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-<?= $c['status']=='Pendente' ? 'warning text-dark' : ($c['status']=='Resolvido' ? 'success' : 'info') ?>">
                            <?= h($c['status']) ?>
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalDetalhes<?= $c['id'] ?>">Ver</button>
                        
                        <?php if($perfil === 'admin' || ($perfil === 'funcionario' && $c['status'] === 'Pendente')): ?>
                            <form method="POST" class="d-inline" onsubmit="return confirm('Deseja excluir?');">
                                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                <input type="hidden" name="acao" value="excluir">
                                <input type="hidden" name="ticket_id" value="<?= $c['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>

                <!-- Modal Detalhes (Leitura, Edição e Resposta) -->
                <div class="modal fade" id="modalDetalhes<?= $c['id'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Chamado #<?= $c['id'] ?> - <?= h($c['titulo']) ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p><strong>Categoria:</strong> <?= h($c['categoria']) ?></p>
                                <p><strong>Descrição:</strong> <?= nl2br(h($c['descricao'])) ?></p>
                                <?php if($c['resposta']): ?>
                                    <hr>
                                    <div class="alert alert-secondary">
                                        <strong>Resposta do Admin:</strong><br><?= nl2br(h($c['resposta'])) ?>
                                    </div>
                                <?php endif; ?>

                                <!-- Formulários Específicos por Perfil -->
                                <?php if($perfil === 'admin'): ?>
                                    <hr>
                                    <form method="POST">
                                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                        <input type="hidden" name="acao" value="responder">
                                        <input type="hidden" name="ticket_id" value="<?= $c['id'] ?>">
                                        <div class="mb-3">
                                            <label>Alterar Status</label>
                                            <select name="status" class="form-select">
                                                <option value="Pendente" <?= $c['status']=='Pendente'?'selected':'' ?>>Pendente</option>
                                                <option value="Em atendimento" <?= $c['status']=='Em atendimento'?'selected':'' ?>>Em atendimento</option>
                                                <option value="Resolvido" <?= $c['status']=='Resolvido'?'selected':'' ?>>Resolvido</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label>Resposta</label>
                                            <textarea name="resposta" class="form-control" rows="3"><?= h($c['resposta'] ?? '') ?></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                                    </form>
                                <?php endif; ?>

                                <?php if($perfil === 'funcionario' && $c['status'] === 'Pendente'): ?>
                                    <hr>
                                    <h6>Editar Chamado</h6>
                                    <form method="POST">
                                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                        <input type="hidden" name="acao" value="editar">
                                        <input type="hidden" name="ticket_id" value="<?= $c['id'] ?>">
                                        <div class="mb-3">
                                            <textarea name="descricao" class="form-control" rows="3" required><?= h($c['descricao']) ?></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-warning">Atualizar Descrição</button>
                                    </form>
                                <?php endif; ?>

                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Modal Criar Chamado (Apenas Funcionário) -->
    <?php if($perfil === 'funcionario'): ?>
    <div class="modal fade" id="modalCriar" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Novo Chamado</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                        <input type="hidden" name="acao" value="criar">
                        
                        <div class="mb-3">
                            <label>Título</label>
                            <input type="text" name="titulo" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Categoria</label>
                            <select name="categoria" class="form-select" required>
                                <option value="hardware">Hardware</option>
                                <option value="software">Software</option>
                                <option value="rede">Rede</option>
                                <option value="outros">Outros</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Prioridade</label>
                            <select name="prioridade" class="form-select" required>
                                <option value="baixa">Baixa</option>
                                <option value="media">Média</option>
                                <option value="alta">Alta</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Descrição do Problema</label>
                            <textarea name="descricao" class="form-control" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Abrir Chamado</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>
</body>
</html>