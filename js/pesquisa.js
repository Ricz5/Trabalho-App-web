// ===== Datas (página inicial, frota e detalhe) =====
// Não deixa escolher datas passadas nem uma devolução antes do levantamento
function hojeISO() {
    const d = new Date();
    const mes = String(d.getMonth() + 1).padStart(2, '0');
    const dia = String(d.getDate()).padStart(2, '0');
    return `${d.getFullYear()}-${mes}-${dia}`;
}

const dataLevantamento = document.getElementById('data-levantamento');
const dataDevolucao = document.getElementById('data-devolucao');

if (dataLevantamento && dataDevolucao) {
    const hoje = hojeISO();
    dataLevantamento.min = hoje;
    dataDevolucao.min = hoje;

    // A devolução nunca pode ser antes do levantamento
    function limitarDevolucao() {
        dataDevolucao.min = dataLevantamento.value || hoje;
        if (dataDevolucao.value && dataDevolucao.value < dataDevolucao.min) {
            dataDevolucao.value = '';
        }
    }

    dataLevantamento.addEventListener('change', limitarDevolucao);
    limitarDevolucao();   // as datas podem já vir preenchidas da pesquisa
}
