# Validação de Aprendizagem - Sistema de Chamados

**1. Qual é a diferença entre autenticação e autorização?**
Autenticação é o processo de comprovar quem o usuário é (fazer o login com e-mail e senha). Autorização é verificar o que esse usuário logado tem permissão para fazer no sistema (por exemplo, um funcionário pode abrir um chamado, mas apenas um administrador pode alterar o seu status).

**2. Por que as senhas não devem ser armazenadas em texto puro?**
Porque, em caso de invasão ou vazamento do banco de dados, os invasores teriam acesso imediato às senhas reais de todos os usuários. Isso é muito grave porque as pessoas costumam repetir a mesma senha em vários serviços diferentes.

**3. Qual é a diferença entre hashing e criptografia?**
O hashing é um processo sem volta: transforma a senha em um código que não pode ser revertido ao original. Apenas comparamos se o código gerado no login é igual ao armazenado. Já a criptografia tem volta: transforma a informação, mas quem possui a chave correta consegue ler o dado original.

**4. Como o sistema identifica o usuário autenticado?**
O sistema utiliza as sessões do PHP. Quando o login é feito com sucesso, o servidor cria um identificador único no navegador (cookie) e guarda os dados do usuário na memória do servidor para conferir suas permissões a cada nova página acessada.

**5. Em qual arquivo é realizada a verificação das permissões?**
A proteção geral das páginas é feita no arquivo `includes/session.php`. No entanto, regras mais detalhadas e de segurança (como impedir que um usuário apague o chamado de outra pessoa) são validadas diretamente nas consultas ao banco de dados, no arquivo `index.php`.

**6. Por que ocultar um botão não impede uma operação indevida?**
Porque a interface da página é controlada pelo usuário. Qualquer pessoa com conhecimento básico pode inspecionar o código da página no navegador e fazer o botão reaparecer, ou então enviar os dados diretamente para o servidor. A verdadeira proteção precisa ser implementada no back-end (servidor).

**7. O que acontece se um funcionário alterar o ID de um chamado na URL?**
O sistema simplesmente bloqueia a ação. A nossa instrução de exclusão ou edição no banco de dados exige obrigatoriamente que o chamado pertença ao usuário logado (`user_id`). Se ele tentar alterar o ID para afetar o chamado de outra pessoa, o banco não encontrará a combinação correta e não executará nada.

**8. Como prepared statements ajudam a prevenir SQL Injection?**
Eles separam o código SQL (instruções do banco) dos dados digitados pelo usuário. O banco de dados passa a tratar o que vem do formulário estritamente como texto comum. Assim, se alguém tentar enviar um comando malicioso, o sistema não o executará.

**9. Qual é a finalidade de um token CSRF?**
É um código temporário e oculto gerado para cada formulário. Ele serve para impedir que outros sites enviem comandos escondidos para o nosso sistema em nome do usuário logado. Sem esse código correto, o nosso sistema rejeita a alteração.

**10. Como sua aplicação impede que um funcionário se torne administrador?**
O perfil de "funcionário" está definido de forma fixa diretamente no código do servidor no momento do cadastro. Mesmo se o usuário manipular o formulário para enviar um perfil de administrador, o sistema ignora essa informação extra e salva apenas o padrão.

**11. Por que a validação de formulários no front-end não é suficiente?**
Porque o usuário pode desativar o JavaScript no navegador ou enviar os dados direto para o servidor usando outros programas, pulando totalmente a interface. A validação no front-end serve para orientar o usuário, mas a segurança real deve ser garantida no back-end.

**12. Como você garante que o logout encerra a sessão?**
O arquivo de logout não faz apenas o redirecionamento de tela. Ele apaga os dados da memória do servidor (`session_unset`), encerra a sessão ativamente (`session_destroy`) e força o navegador a apagar o cookie da sessão atual.

**13. Qual vulnerabilidade a IA identificou durante a auditoria?**
A IA ajudou a identificar e prevenir a vulnerabilidade de manipular chamados de terceiros (IDOR), garantindo na consulta que o usuário só pode editar chamados próprios e que ainda estejam como "Pendente". Também preveniu o "Session Fixation" ao gerar um novo ID de sessão logo após o login.

**14. Qual decisão sugerida pela IA você precisou revisar ou modificar?**
Decidimos utilizar um único arquivo principal (`index.php`) usando as janelas sobrepostas (Modais) do Bootstrap para gerenciar os chamados. Isso simplificou a arquitetura em vez de criar múltiplos arquivos separados, permitindo focar o nosso tempo na segurança e regras de negócio.

**15. Como você demonstraria que o controle de acesso funciona corretamente?**
Eu abriria dois navegadores ao mesmo tempo. Em um, faria login como funcionário e tentaria manipular a página para apagar chamados de outros, demonstrando a recusa do sistema. No outro, entraria como Administrador para mostrar as opções exclusivas de mudar o status dos chamados, provando que o acesso é devidamente restrito por perfil.