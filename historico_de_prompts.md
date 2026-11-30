# Histórico de Interação com Inteligência Artificial

Este arquivo documenta os principais comandos (prompts) utilizados com a IA para estruturar, codificar e auditar este MVP, demonstrando o uso consciente da ferramenta conforme orientação do desafio.

### Etapa 1: Planejamento e Arquitetura
> *"Analise os requisitos da atividade fornecida no arquivo AF.pdf. Tenho 120 minutos para desenvolver a aplicação usando PHP e MySQL. Organize um backlog técnico priorizado, identifique as dependências entre as funcionalidades, proponha uma arquitetura simples e defina critérios de aceitação. Ainda não escreva código. Apresente as decisões técnicas e suas justificativas."*

### Etapa 2: Banco de Dados
> *"Com base nos requisitos e no planejamento aprovado, proponha a modelagem relacional do banco de dados MySQL. Justifique os tipos de dados, chaves e restrições. Gere o script SQL de criação das tabelas e um script seguro de inicialização contendo um administrador, dois funcionários e chamados de exemplo. Utilize apenas dados fictícios."*
> *"Simule essa ação e verifique se esta tudo correto."*

### Etapa 3: Autenticação e Sessão
> *"Vamos avançar. Quero usar um arquivo único para visual e lógica, e exibir mensagens via variáveis de sessão temporárias. Crie os arquivos de configuração segura, registro, login e logout respeitando os requisitos RF01, RF02, RS01 e RS08."*

### Etapa 4: CRUD e Painel
> *"Prefiro que o formulário de 'Abrir novo chamado' seja uma janelinha flutuante (Modal do Bootstrap) dentro do próprio painel (index.php). Crie a lógica e a interface aplicando rigorosamente as prevenções XSS, CSRF e IDOR (restringindo exclusão/edição para chamados pendentes do próprio autor)."*

### Etapa 5: Auditoria
> *"Antes de avançarmos, simule o teste manual do Checklist de Auditoria (Item 8 do PDF) assumindo os papéis de Carlos (Funcionário) e Roberto (Admin). Verifique IDOR, XSS, CSRF, Manipulação de status e Restrição de edição."*