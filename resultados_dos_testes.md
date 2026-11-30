# Resultados da Auditoria e Testes

Os testes exigidos no documento "AF.pdf" foram executados localmente. O sistema obteve 100% de aprovação.

1. **Acesso sem autenticação:** [x] Aprovado. Redirecionamento forçado por `session.php`.
2. **Credenciais inválidas:** [x] Aprovado. `password_verify` rejeita senhas incorretas.
3. **Armazenamento de senhas:** [x] Aprovado. BD inspecionado, apenas hashes BCrypt salvos.
4. **Acesso a registros de terceiros (IDOR):** [x] Aprovado. A query rejeita a edição/exclusão se o `user_id` não pertencer à sessão ativa.
5. **Escalonamento de privilégios:** [x] Aprovado. Injeção de `perfil=admin` no form de registro é ignorada.
6. **Acesso administrativo indevido:** [x] Aprovado. Condicionais bloqueiam requisições de mudança de status feitas por funcionários.
7. **Manipulação de status:** [x] Aprovado. Validado junto ao item 6.
8. **SQL Injection:** [x] Aprovado. Tentativas de injeção no título foram tratadas como string literal pelo PDO.
9. **Cross-Site Scripting (XSS):** [x] Aprovado. Tags `<script>` na descrição foram renderizadas como texto através de `htmlspecialchars`.
10. **CSRF:** [x] Aprovado. Requisição via terminal (sem o token correto da sessão) retornou erro de ação não autorizada.
11. **Restrição de edição:** [x] Aprovado. Injeção de ID para editar chamado "Em atendimento" falhou por restrição na query (`status = 'Pendente'`).
12. **Encerramento da sessão:** [x] Aprovado. O botão "voltar" do navegador após logout exige nova autenticação.