# Arquitetura inicial — Minha Escola LMS

## Decisões
- Uma instituição, sem multi-tenancy na primeira versão.
- Laravel 13 + Vue 3 + TypeScript + Inertia.
- PostgreSQL como banco de produção.
- Vídeos incorporados por URL de provedores externos; não armazenar vídeo no servidor web.
- Papéis iniciais: admin, teacher, student. Permissões granulares serão introduzidas antes da área financeira e dos relatórios.

## Regras de domínio já estabelecidas
- Registro público sempre cria usuário `student`.
- Apenas administrador ativo pode criar cursos nesta entrega.
- Curso publicado aparece no catálogo público.
- Matrícula é única por combinação aluno/curso.
- Valores monetários são armazenados em centavos inteiros.
- O status do curso não substitui o controle de matrícula e pagamento.

## Pendências antes de produção
- Verificação obrigatória de e-mail e configuração SMTP.
- Políticas de autorização dedicadas para cada recurso.
- CRUD de módulos e aulas.
- Matrícula gratuita transacional.
- Pagamentos Asaas com assinatura de webhook, idempotência e conciliação.
- Progresso por aula, avaliações, certificados e auditoria.
- Testes automatizados de acesso horizontal/vertical.
- Política LGPD, retenção, backups e resposta a incidentes.
