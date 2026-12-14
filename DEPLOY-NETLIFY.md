# Preservar o endereço Netlify

1. Publique o backend Laravel em um serviço com PHP 8.3+, Composer, extensões Laravel e PostgreSQL. Aponte o document root para a pasta `public/`.
2. Configure `.env` de produção (`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, banco, sessão, e-mail e chaves).
3. Rode `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force`, `npm ci && npm run build`, `php artisan config:cache`, `php artisan route:cache` e `php artisan view:cache`.
4. Atualize `netlify.toml`, substituindo o domínio de exemplo pelo domínio HTTPS real do backend.
5. Faça deploy novamente na Netlify. O domínio `shimmering-crisp-05f7f9.netlify.app` permanece o mesmo; a Netlify encaminhará as requisições para o Laravel.
6. Ajuste cookies/sessão e CORS no backend para os dois domínios. Teste login, logout, upload e links internos. Se a aplicação usar sessão cross-site, cookies precisam de `Secure` e política `SameSite` compatível.

A Netlify é proxy/entrada pública nesta arquitetura, não o servidor PHP. Sem backend publicado e configurado, o proxy não funcionará.
