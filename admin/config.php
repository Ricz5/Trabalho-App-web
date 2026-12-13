<?php
// Credenciais do painel de administração.
// Para testar o painel (admin/entrar.php): utilizador "admin", palavra-passe "rentgo2026".
// No código guarda-se só o hash da palavra-passe (password_hash), nunca a palavra-passe em si.
// Para a mudar, gera um hash novo com: php -r "echo password_hash('nova-palavra-passe', PASSWORD_DEFAULT);"
const ADMIN_UTILIZADOR = 'admin';
const ADMIN_PASSWORD = '$2y$10$MZ1bB.mUvJJpzRgOW36JUONYCwxu7jecCQoUJ9v.w/SwIfFDaf6Oa';
