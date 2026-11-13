document.addEventListener("DOMContentLoaded", () => {
    window.modalFundo = document.getElementById("modal-fundo");
    window.modalTitulo = document.getElementById("modal-titulo");
    window.modalAction = document.getElementById("modal-action");
    window.modalId = document.getElementById("modal-id");
    window.modalNome = document.getElementById("modal-nome");
    window.modalDescricao = document.getElementById("modal-descricao");
    window.modalPreco = document.getElementById("modal-preco");
    window.modalDuracao = document.getElementById("modal-duracao"); // <-- Adicionado
    window.modalAtivo = document.getElementById("modal-ativo");     // <-- Adicionado
});

function activarModal() { console.warn("Use ativarModal(dados) ou fecharModal()"); }

function ativarModal(dados = null) {
    if (!window.modalFundo) return;

    if (dados) {
        window.modalTitulo.innerText = "Editar Serviço";
        window.modalAction.value = "edit";
        window.modalId.value = dados.id_servico;
        window.modalNome.value = dados.nome;
        window.modalDescricao.value = dados.descricao || "";
        window.modalPreco.value = dados.preco;
        
        window.modalDuracao.value = dados.duracao || "00:00:00"; 
        
        window.modalAtivo.checked = (dados.ativo == 1 || dados.ativo == true || dados.ativo == "1"); 
    } else {
        window.modalTitulo.innerText = "Adicionar Novo Serviço";
        window.modalAction.value = "add";
        window.modalId.value = "";
        window.modalNome.value = "";
        window.modalDescricao.value = "";
        window.modalPreco.value = "";
        window.modalDuracao.value = "00:45:00"; 
        window.modalAtivo.checked = true;
    }

    window.modalFundo.style.display = "flex";
}

function fecharModal() {
    if (window.modalFundo) {
        window.modalFundo.style.display = "none";
    }
}

function deletarServico(id, nome) {
    if (confirm("Tem certeza que deseja excluir o serviço '" + nome + "'?")) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '';

        const inputAction = document.createElement('input');
        inputAction.type = 'hidden';
        inputAction.name = 'action';
        inputAction.value = 'delete';

        const inputId = document.createElement('input');
        inputId.type = 'hidden';
        inputId.name = 'id';
        inputId.value = id;

        form.appendChild(inputAction);
        form.appendChild(inputId);
        document.body.appendChild(form);
        form.submit();
    }
}