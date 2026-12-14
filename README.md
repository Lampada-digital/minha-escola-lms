# Minha Escola LMS — kit inicial

Este pacote é uma camada inicial de código para aplicar sobre uma instalação limpa do **Laravel 13 + Vue Starter Kit oficial**. Não é uma instalação Laravel completa: o instalador oficial cria os arquivos-base, autenticação, Inertia, Vue, TypeScript e Tailwind.

## O que esta entrega inclui
- Migração para perfis de usuário (`admin`, `teacher`, `student`) e estado da conta.
- Estrutura inicial de cursos, módulos, aulas e matrículas.
- Models Eloquent e relacionamentos.
- Portal público com catálogo de cursos.
- Dashboard autenticado com visões por perfil.
- Cadastro administrativo de cursos (criar/listar/publicar).
- Seeder opcional para promover um usuário existente a administrador.
- Autorização no servidor para operações administrativas.

## 1. Criar a aplicação-base
No Codespaces, no terminal, execute:

```bash
composer global require laravel/installer
laravel new minha-escola-lms
```

Nas perguntas do instalador, selecione:
- Starter kit: **Vue**
- Authentication: **Laravel built-in authentication**
- Database: **PostgreSQL** (ou escolha SQLite apenas para teste inicial)
- Testing: Pest ou PHPUnit

Depois:

```bash
cd minha-escola-lms
npm install
```

## 2. Aplicar este kit
Extraia o conteúdo deste ZIP na raiz da pasta `minha-escola-lms`, mesclando as pastas e mantendo os arquivos-base do Laravel que não estiverem no ZIP.

## 3. Configurar ambiente
Edite `.env` e configure PostgreSQL:

```dotenv
APP_NAME="Minha Escola LMS"
APP_LOCALE=pt_BR
APP_FALLBACK_LOCALE=pt_BR
APP_TIMEZONE=America/Sao_Paulo
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=minha_escola_lms
DB_USERNAME=postgres
DB_PASSWORD=COLOQUE_SUA_SENHA
```

Não coloque `.env` no Git. O `.gitignore` padrão do Laravel já deve ignorá-lo.

Para testar rapidamente sem servidor PostgreSQL, mantenha SQLite configurado no `.env` gerado pelo Laravel. As migrações deste kit são compatíveis com SQLite e PostgreSQL.

## 4. Executar migrações e compilar

```bash
php artisan migrate
php artisan db:seed  # opcional: cria um curso demonstrativo
npm run build
composer run dev
```

Abra o endereço local indicado pelo Codespaces e encaminhe a porta 8000 como **Public** somente se realmente quiser expor uma demonstração. Para uso real, mantenha-a privada até configurar HTTPS, domínio, e-mail e controles de produção.

## 5. Criar administrador

1. Registre uma conta normalmente em `/register`.
2. No terminal, execute:

```bash
php artisan tinker
```

3. No Tinker:

```php
$user = App\Models\User::where('email', 'SEU_EMAIL')->firstOrFail();
$user->role = 'admin';
$user->save();
```

4. Digite `exit`.
5. Entre novamente. O dashboard administrativo aparecerá para esse usuário.

**Nunca** permita que o formulário público de registro escolha o próprio papel. Novos cadastros permanecem como `student` por padrão.

## 6. Rotas desta entrega
- `/` — portal público e catálogo.
- `/dashboard` — área autenticada, conteúdo conforme perfil.
- `/admin/courses` — lista administrativa (somente admin).
- `/admin/courses/create` — formulário (somente admin).
- `POST /admin/courses` — criação (somente admin).

## 7. Próximas etapas
1. CRUD completo de módulos, aulas e materiais.
2. Matrículas gratuitas e controle de acesso às aulas.
3. Avaliações, tentativas, notas e certificados.
4. Integração Asaas em ambiente sandbox com webhooks idempotentes.
5. E-mail transacional, auditoria, backups, observabilidade e hardening de produção.

## Segurança
Este é um primeiro incremento funcional, não uma plataforma pronta para receber pagamentos ou dados reais. Antes de produção: configurar HTTPS, e-mail verificado, política de senhas, rate limiting, backups testados, logs, revisão de permissões, política LGPD e testes automatizados. Não armazenar dados de cartão. Segredos nunca devem ir para o frontend ou Git.
