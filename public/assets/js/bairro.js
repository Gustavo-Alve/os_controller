const formOs       = document.querySelector('.os-form');
const selectCidade = document.getElementById('cidade_id');
const selectBairro = document.getElementById('bairro_id');

function resetarBairros(texto = 'Selecione primeiro a cidade') {
    selectBairro.innerHTML = `<option value="" disabled selected>${texto}</option>`;
    selectBairro.disabled = true;
}

selectCidade.addEventListener('change', async () => {
    const cidadeId = selectCidade.value;

    if (!cidadeId) {
        resetarBairros();
        return;
    }

    resetarBairros('Carregando bairros...');

    try {
        const response = await fetch(`/os_controller/os/listarBairros?cidade_id=${encodeURIComponent(cidadeId)}`);

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const bairros = await response.json();

        if (bairros.length === 0) {
            resetarBairros('Nenhum bairro cadastrado para esta cidade');
            return;
        }

        selectBairro.innerHTML = '<option value="" disabled selected>Selecione um bairro</option>';

        bairros.forEach(bairro => {
            const option = document.createElement('option');
            option.value = bairro.id;
            option.textContent = bairro.nome;
            selectBairro.appendChild(option);
        });

        selectBairro.disabled = false;
    } catch (erro) {
        console.error('Erro ao buscar bairros:', erro);
        resetarBairros('Erro ao carregar bairros');
    }
});

// Ao clicar em "Limpar", bloqueia o select de bairro novamente
formOs.addEventListener('reset', () => {
    setTimeout(() => resetarBairros(), 0);
});