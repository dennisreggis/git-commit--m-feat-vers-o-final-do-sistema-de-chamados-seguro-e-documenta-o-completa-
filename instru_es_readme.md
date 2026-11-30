# Sistema Seguro de Chamados (MVP)

Este é um MVP de um sistema interno para gerenciamento de chamados de suporte técnico, desenvolvido como Atividade Final. O foco do projeto é a implementação rigorosa de regras de negócio e segurança no back-end.

## Tecnologias Utilizadas
* **Back-end:** PHP Vanilla (puro)
* **Banco de Dados:** MySQL (via PDO)
* **Front-end:** HTML5, CSS3 e Bootstrap 5 (via CDN)

## Instruções de Instalação e Execução

1. **Clone o repositório:**
   Coloque os arquivos na pasta pública do seu servidor web local (ex: `htdocs` no XAMPP ou `www` no WAMP).
2. **Configure o Banco de Dados:**
   * Acesse seu MySQL (via phpMyAdmin ou terminal).
   * Execute o script `schema.sql` para criar o banco `sistema_chamados` e as tabelas `users` e `tickets`.
   * Edite o arquivo `config/database.php` com as credenciais do seu banco de dados local (usuário e senha).
3. **Inicialize os Dados (Setup):**
   * Pelo navegador, acesse: `http://localhost/seu-projeto/setup.php`.
   * Este script criará o Administrador, os Funcionários e chamados de exemplo.
   * **ATENÇÃO:** Após executar com sucesso, **exclua o arquivo `setup.php`** por questões de segurança.
4. **Utilize o Sistema:**
   * Acesse `http://localhost/seu-projeto/login.php`.
   * Credenciais de exemplo: `roberto@empresa.com` (Admin) ou `carlos@empresa.com` (Funcionário). A senha para todos é `senha123`.

## Estrutura do Projeto
* `/config`: Conexão com o banco de dados.
* `/includes`: Regras de sessão e controle de acesso.
* `index.php`: Painel principal (Listagem, Criação e Edição via Modais).
* `login.php` / `register.php`: Fluxo de autenticação.
* `logout.php`: Encerramento seguro de sessão.