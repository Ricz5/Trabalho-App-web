// ===== Total da reserva (só detalhe.php) =====
// Só mostra o total enquanto se escolhe; a reserva é validada, calculada e guardada pelo detalhe.php.
const formReserva = document.getElementById('form-reserva');

if (formReserva) {
    // Preços do carro, escritos pelo detalhe.php nos atributos data-*
    const PRECO_BAIXA = Number(formReserva.dataset.precoBaixa);   // €/dia na época baixa
    const PRECO_ALTA = Number(formReserva.dataset.precoAlta);     // €/dia na época alta (+10%)

    const inLevantamento = document.getElementById('data-levantamento');
    const inDevolucao = document.getElementById('data-devolucao');
    const extras = document.querySelectorAll('.extra');   // as checkboxes dos extras
    const caixaTotal = document.getElementById('total-reserva');

    // 29 → "29" · 31.9 → "31,90"
    function euros(valor) {
        return Number.isInteger(valor) ? String(valor) : valor.toFixed(2).replace('.', ',');
    }

    // "1 dia" / "3 dias"
    function nDias(n) {
        return n + (n === 1 ? ' dia' : ' dias');
    }

    function calcularTotal() {
        if (!inLevantamento.value || !inDevolucao.value) {
            caixaTotal.style.display = 'none';
            return;
        }

        // Datas à meia-noite local. O round absorve as mudanças de hora (verão/inverno)
        const inicio = new Date(inLevantamento.value + 'T00:00:00');
        const fim = new Date(inDevolucao.value + 'T00:00:00');
        const dias = Math.max(1, Math.round((fim - inicio) / 86400000));

        // Conta os dias de época alta (junho a setembro: meses 5 a 8, porque em JS começam em 0)
        let diasAlta = 0;
        for (let i = 0; i < dias; i++) {
            const dia = new Date(inicio);
            dia.setDate(inicio.getDate() + i);
            if (dia.getMonth() >= 5 && dia.getMonth() <= 8) diasAlta++;
        }
        const diasBaixa = dias - diasAlta;

        // Preço por dia dos extras marcados
        let extrasDia = 0;
        extras.forEach(extra => {
            if (extra.checked) extrasDia += Number(extra.dataset.preco);
        });

        // Cada dia paga o preço da sua época; os extras pagam-se em todos os dias
        // (arredondado ao cêntimo para não aparecerem valores como 31.900000000000002)
        const total = Math.round((diasAlta * PRECO_ALTA + diasBaixa * PRECO_BAIXA + dias * extrasDia) * 100) / 100;

        // Texto do detalhe, ex.: "2 dias época alta (31,90€) + 1 dia época baixa (29€)"
        const partes = [];
        if (diasAlta > 0) partes.push(`${nDias(diasAlta)} época alta (${euros(PRECO_ALTA)}€)`);
        if (diasBaixa > 0) partes.push(`${nDias(diasBaixa)} época baixa (${euros(PRECO_BAIXA)}€)`);
        if (extrasDia > 0) partes.push(`${dias} × ${extrasDia}€ de extras`);

        document.getElementById('total-detalhe').textContent = partes.join(' + ');
        document.getElementById('total-valor').textContent = euros(total);
        caixaTotal.style.display = 'block';
    }

    // Recalcula ao mudar uma data ou um extra
    inLevantamento.addEventListener('change', calcularTotal);
    inDevolucao.addEventListener('change', calcularTotal);
    extras.forEach(extra => extra.addEventListener('change', calcularTotal));

    // Mostra logo o total se as datas já vierem preenchidas (ex.: depois de um erro)
    calcularTotal();
}
