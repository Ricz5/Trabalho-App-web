// ===== Menu móvel (todas as páginas) =====
const btn = document.querySelector('.menu-toggle');   // botão ☰
const menu = document.getElementById('menu');         // o <nav>

// Só corre se os dois existirem (evita erros)
if (btn && menu) {
    btn.addEventListener('click', () => {
        const aberto = menu.classList.toggle('open');   // liga/desliga a classe "open" e devolve true/false
        btn.setAttribute('aria-expanded', aberto);      // atualiza o atributo de acessibilidade
    });
}

// ===== Mostrar / ocultar palavra-passe (só entrar.php) =====
const password = document.getElementById('password');
const mostrar = document.getElementById('mostrar-password');

if (password && mostrar) {
    mostrar.addEventListener('click', () => {
        const visivel = password.type === 'text';                // já está visível?
        password.type = visivel ? 'password' : 'text';           // alterna o tipo do input
        mostrar.textContent = visivel ? 'Mostrar' : 'Ocultar';   // alterna o texto do botão
    });
}
