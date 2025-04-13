  // Modal de Cadastro
  const modal = document.getElementById("modal-cadastro");
  const openModal = document.getElementById("open-modal");
  const closeModal = document.getElementsByClassName("close")[0];
  
  // Abre o modal quando o link "Cadastre-se aqui" é clicado
  openModal.onclick = function() {
      modal.style.display = "block";
  }
  
  // Fecha o modal quando o 'x' é clicado
  closeModal.onclick = function() {
      modal.style.display = "none";
  }
  
  // Fecha o modal se o usuário clicar fora da caixa de conteúdo
  window.onclick = function(event) {
      if (event.target == modal) {
          modal.style.display = "none";
      }
  }
  function validarFormulario(event) {
    // Coleta os valores dos campos
    const nomeC = document.getElementById("nomeC").value.trim();
    const emailC = document.getElementById("emailC").value.trim();
    const foneC = document.getElementById("foneC").value.trim();
    const senhaC = document.getElementById("senhaC").value.trim();
    const confirmaSenha = document.getElementById("confirma-senha").value.trim();

    // Seleciona os spans para exibir as mensagens de erro
    const spans = document.querySelectorAll(".span-required");

    // Reseta as mensagens de erro
    spans.forEach(span => {
        span.style.display = "none"; // Esconde todas as mensagens inicialmente
    });

    let formularioValido = true; // Flag para verificar se o formulário é válido

    // Validação de Nome
    if (nomeC.length < 3 || nomeC.length === 0) {
        spans[0].style.display = "block"; // Exibe a mensagem de erro para nome
        formularioValido = false; // Formulário não é válido
    }

    // Validação de Email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(emailC) || emailC.length === 0) {
        spans[1].style.display = "block"; // Exibe a mensagem de erro para email
        formularioValido = false; // Formulário não é válido
    }

    // Validação de Telefone
    const foneRegex = /^(\(\d{2}\)\s?)?\d{4,5}[-]?\d{4}$/;
    if (!foneRegex.test(foneC) || foneC.length < 9) {
        spans[2].style.display = "block"; // Exibe a mensagem de erro para telefone
        formularioValido = false; // Formulário não é válido
    }

    // Validação de Senha
    if (senhaC.length < 8 || senhaC.length === 0) {
        spans[3].style.display = "block"; // Exibe a mensagem de erro para senha
        formularioValido = false; // Formulário não é válido
    }

    // Validação de Confirmação de Senha
    if (senhaC !== confirmaSenha) {
        spans[4].style.display = "block"; // Exibe a mensagem de erro para confirmação de senha
        formularioValido = false; // Formulário não é válido
    }

    // Habilita ou desabilita o botão de submit com base na validade do formulário
    const submitBtn = document.getElementById("submitBtn");
    submitBtn.disabled = !formularioValido; 
}

// Adiciona o evento de validação aos campos
const campos = document.querySelectorAll("#nomeC, #emailC, #foneC, #senhaC, #confirma-senha");

campos.forEach(campo => {
    campo.addEventListener("input", validarFormulario); // Sempre que o usuário digitar, valida
});

// A função de validação é chamada quando o formulário é submetido
document.getElementById("form").addEventListener("submit", function(event) {
    // Só envia o formulário se ele for totalmente válido
    if (!document.getElementById("submitBtn").disabled) {
        return true; // Permite que o formulário seja enviado
    } else {
        event.preventDefault(); // Caso contrário, impede o envio
        alert("Por favor, preencha todos os campos corretamente.");
    }
});