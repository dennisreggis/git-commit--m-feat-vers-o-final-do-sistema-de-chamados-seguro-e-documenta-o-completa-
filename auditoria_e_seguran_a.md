# Medidas de Segurança Implementadas

Este documento detalha como os requisitos obrigatórios de segurança (RS01 a RS10) foram atendidos na aplicação.

| ID | Vulnerabilidade / Requisito | Como foi mitigado | Justificativa / Arquivo |
|---|---|---|---|
| **RS01** | Proteção de senhas | Uso de `password_hash()` e `password_verify()` com o algoritmo BCrypt. | Nenhuma senha trafega em texto puro. (Ref: `register.php`, `login.php`) |
| **RS02** | Proteção de páginas | Verificação de `$_SESSION['user_id']` no início dos arquivos. | Redireciona usuários não logados antes de carregar o HTML. (Ref: `includes/session.php`) |
| **RS03** | Controle de permissões | Função `requireAdmin()` e blocos lógicos `if ($perfil === 'admin')`. | A interface e o back-end só processam ações de status se a sessão for de administrador. |
| **RS04** | SQL Injection | Uso exclusivo do objeto PDO com *Prepared Statements* (`prepare` e `execute`). | Separa a query SQL dos dados inseridos pelo usuário, neutralizando injeções. |
| **RS05** | XSS (Cross-Site Scripting) | Criação da função global `h($text)` usando `htmlspecialchars()`. | Todo conteúdo gerado pelo usuário é escapado na renderização do HTML (`index.php`). |
| **RS06** | IDOR | Adição da condição `AND user_id = ?` nas queries de UPDATE e DELETE de funcionários. | Garante que um usuário não possa manipular o ID do formulário para afetar chamados de terceiros. |
| **RS07** | CSRF | Geração de `$_SESSION['csrf_token']` via `random_bytes(32)` verificado via `hash_equals()`. | Impede que requisições falsificadas de outros sites executem ações no sistema. |
| **RS08** | Segurança da Sessão | Uso de `session_regenerate_id(true)` no login e deleção do cookie no logout. | Previne ataques de *Session Fixation* e *Session Hijacking*. |
| **RS09** | Validação de dados | Verificações com `empty()` e `trim()` diretamente no PHP. | O back-end não confia no atributo `required` do HTML. |
| **RS10** | Escalonamento de Privilégios | O insert de cadastro tem a string `'funcionario'` *hardcoded*. | Ignora qualquer tentativa do usuário injetar o perfil admin via POST. |