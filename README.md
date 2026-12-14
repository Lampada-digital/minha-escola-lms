# Minha Escola LMS — pacote atualizado para Codespaces

Projeto-base próprio em **Laravel 13 + PHP 8.3+ + Vue 3 + TypeScript + Inertia + PostgreSQL**. Idioma pt-BR, uma instituição, vídeos hospedados externamente e três perfis (`admin`, `teacher`, `student`).

> **Importante:** este ZIP contém o código da aplicação e sua configuração de instalação; não inclui `vendor/`, `node_modules/` nem credenciais. O primeiro `composer install` e `npm install` baixam as dependências. O projeto não foi executado contra um servidor PostgreSQL nesta entrega.

## Começar no GitHub Codespaces

1. Abra o repositório `Lampada-digital/minha-escola-lms` no Codespaces.
2. Faça upload deste ZIP no Codespaces, extraia-o e copie o conteúdo da pasta `minha-escola-lms-atualizado/` para a raiz do repositório. Se o repositório já tiver arquivos próprios, revise antes de sobrescrever.
3. No terminal, execute:

```bash
bash scripts/install-codespaces.sh
```

O script instala as dependências PHP/JS, prepara `.env` e gera a chave. Depois configure o banco no `.env` e execute:

```bash
php artisan migrate --seed
npm run build
composer run dev
```

Para desenvolvimento sem PostgreSQL, pode usar SQLite: defina `DB_CONNECTION=sqlite` e crie o arquivo `database/database.sqlite` (`touch database/database.sqlite`). Para produção, use PostgreSQL gerenciado.

## Primeiro administrador

O cadastro público cria sempre `student`. Depois de criar sua conta:

```bash
php artisan user:promote-admin seu-email@exemplo.com
```

Não existe campo público para escolher perfil. Proteções de acesso ficam no servidor.

## Funcionalidades incluídas

- Portal público com catálogo de cursos publicados.
- Cadastro, login e logout com sessão Laravel; validação e hash de senha.
- Dashboard com conteúdo conforme perfil.
- Administração de cursos: listar, criar, editar, publicar/rascunhar e excluir.
- Modelos e migrations para cursos, módulos, aulas, matrículas e progresso de aulas.
- Área do aluno com matrículas e acesso a aulas do curso matriculado.
- Perfil de professor e cursos atribuídos (base inicial).
- Seeder demonstrativo opcional.

## Netlify e o endereço atual

O endereço `https://shimmering-crisp-05f7f9.netlify.app/` pode ser mantido, mas **Netlify não executa Laravel/PHP**. A aplicação Laravel precisa ficar em um host que execute PHP (por exemplo, VPS ou serviço compatível). Depois de publicar o backend, configure `netlify.toml` para encaminhar as requisições ao domínio do backend. No arquivo, substitua `https://SEU-BACKEND-LARAVEL.example.com` pelo endereço real do backend. Até isso acontecer, o endereço Netlify não exibirá a aplicação dinâmica; apenas manter o mesmo endereço não publica o Laravel.

O arquivo `netlify.toml` é um modelo de proxy e precisa ser ajustado após o backend estar online. Configure também `APP_URL`, CORS, cookies seguros e `SESSION_DOMAIN` conforme os domínios finais.

## Comandos úteis

```bash
php artisan migrate:fresh --seed   # APAGA tabelas; use somente em ambiente descartável
php artisan route:list
php artisan test
npm run dev
```

## Antes de produção

Configurar HTTPS, SMTP/verificação de e-mail, backups restauráveis, logs, rate limiting, políticas de autorização, monitoramento, política LGPD e testes. Não usar dados reais até revisar segurança. Pagamentos, certificados, avaliações e armazenamento de vídeo não fazem parte desta versão.
