// ===== Formulário do cartão (só pagamento.php) =====
// Formata os campos enquanto se escreve. O pagamento.php valida tudo outra vez no servidor

// Número: só algarismos, em grupos de 4 ("4242424242424242" → "4242 4242 4242 4242")
const campoNumero = document.getElementById('numero-cartao');
campoNumero.addEventListener('input', () => {
    const algarismos = campoNumero.value.replace(/\D/g, '').slice(0, 16);
    campoNumero.value = algarismos.replace(/(\d{4})(?=\d)/g, '$1 ');
});

// Validade: só algarismos, com a barra depois do mês ("1228" → "12/28")
const campoValidade = document.getElementById('validade');
campoValidade.addEventListener('input', () => {
    const algarismos = campoValidade.value.replace(/\D/g, '').slice(0, 4);
    campoValidade.value = algarismos.length > 2 ? algarismos.slice(0, 2) + '/' + algarismos.slice(2) : algarismos;
});
