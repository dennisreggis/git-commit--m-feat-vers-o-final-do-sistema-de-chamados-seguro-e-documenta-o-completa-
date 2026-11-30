# Planejamento e Decisões de Arquitetura

## 1. Arquitetura de Software
Optou-se por uma arquitetura monolítica simples em PHP Vanilla. As requisições de formulários (POST) e a interface (HTML/GET) coexistem no mesmo arquivo (ex: `index.php`), processando a lógica no topo e renderizando o visual abaixo. 
* **Justificativa:** Para um MVP desenvolvido em 120 minutos com foco em segurança (autenticação, autorização e validações), frameworks ou separações complexas (como MVC estrito) adicionariam uma camada de complexidade desnecessária e consumiriam tempo que foi melhor investido em tratamento de vulnerabilidades.

## 2. Backlog Técnico Priorizado
O desenvolvimento seguiu uma abordagem incremental:
1. **Modelagem e Banco de Dados (Estrutura):** Criação das tabelas com restrições `UNIQUE` e `ENUM` para garantir integridade a nível de banco.
2. **Autenticação e Sessão (Barreira de Entrada):** Implementação de cadastro (forçando perfil `funcionario`), login com hashes e proteção global de rotas.
3. **CRUD de Chamados (Regras de Negócio):** Criação, edição e exclusão restritas por regras de IDOR e perfis.
4. **Painel Dinâmico:** Contagem de chamados e segregação de visibilidade (Admin vs Funcionário).
5. **Auditoria e Proteção:** Implementação de tokens CSRF e escape de XSS na interface.

## 3. Critérios de Aceite Atendidos
* [x] Cadastro de funcionário forçando perfil seguro.
* [x] Sessões seguras (regeneração de ID).
* [x] Admin vê todos os chamados e altera status.
* [x] Funcionário vê apenas os seus, edita/exclui apenas os 'Pendentes'.
* [x] Indicadores calculados dinamicamente no painel.