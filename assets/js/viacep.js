async function buscarCep(cep) {
    const url = `https://viacep.com.br/ws/${cep}/json/`;

    try{
        console.log(`Buscando CEP: ${cep}`);
        
        const resposta = await fetch (url);

        if(!resposta.ok){
            throw new Error(`Erro ao buscar CEP: ${resposta.status}`);
    }

    const dados = await resposta.json();
    if (dados.erro) {
        console.error(`CEP não encontrado: ${cep}`);
        return {erro: true};
    }

    return {
        erro: false,
        cep: dados.cep,
        logradouro: dados.logradouro,
        bairro: dados.bairro,
        localidade: dados.localidade,
        uf: dados.uf
    }

} catch (error) {
            console.error('Erro ao buscar o CEP:', error);
            return null;
        }
 

}


const campoCep = document.getElementById('cep');

if (campoCep) {
    const campoLogradouro = document.getElementById('logradouro');
    const campoBairro = document.getElementById('bairro');
    const campoLocalidade = document.getElementById('localidade');
    const campoUf = document.getElementById('uf');
    const cepStatus = document.getElementById('cep-status');
    const btnEnviar = document.querySelector('#form-cadastro button[type="submit"]');

    /*function limparCamposEndereco() {
        campoLogradouro.value = '';
        campoBairro.value = '';
        campoLocalidade.value = '';
        campoUf.value = '';
    }*/

    const camposEndereco = [campoLogradouro, campoBairro, campoLocalidade, campoUf];

    function limparCampoEndereco() {
        camposEndereco.forEach((campo) => { 
            campo.value = '';
        });
    }

    function alternarCarregamento(carregando) {
        camposEndereco.forEach(campo => {
            campo.ariaReadOnly = carregando;
            campo.classList.toggle('campo-carregando', carregando);
        });
        if (btnEnviar) {
            btnEnviar.disabled = carregando;
        }
    }

    campoCep.addEventListener('blur', async () => {   

     const cepLimpo = campoCep.value.replace(/\D/g, '');   

    cepStatus.textContent = 'Buscando CEP...';
    cepStatus.classList.remove('texto-erro');
    

    const endereco = await buscarCep(cepLimpo);

    if (!endereco || endereco.erro) {
        cepStatus.textContent = 'CEP não encontrado, verifique os números digitados';
        cepStatus.classList.add('texto-erro');
        campoCep.classList.add('input-erro');
        campoCep.classList.remove('input-sucesso');
        limparCamposEndereco();
        return;
    }

    cepStatus.textContent = '';
    campoLogradouro.value = endereco.logradouro;
    campoBairro.value = endereco.bairro;
    campoLocalidade.value = endereco.localidade;
    campoUf.value = endereco.uf;

    cepStatus.textContent = 'Endereço preenchido automaticamente';
    cepStatus.classList.remove('texto-erro');
    cepStatus.classList.remove('input-erro');
    cepStatus.classList.add('input-sucesso');

    animarCamposPreenchidos();

    if(campoLogradouro.value === '') {
        campoLogradouro.focus();
    }

    });

}