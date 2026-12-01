
function validarEmail() {
    const email = document.getElementById("email").value;
    const erroEmail = document.getElementById("erroEmail");
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!regex.test(email)) {
        erroEmail.textContent = "Digite um e-mail válido.";
        return false;
    } else {
        erroEmail.textContent = "";
        return true;
    }
}

function validarSenha() {
    const senha = document.getElementById("senha").value;
    const erroSenha = document.getElementById("erroSenha");
    const regex = /^(?=.*[a-zA-Z])(?=.*\d)[A-Za-z\d]{6,}$/;

    if (!regex.test(senha)) {
        erroSenha.textContent = "A senha deve ter no mínimo 6 caracteres e conter letras e números.";
        return false;
    } else {
        erroSenha.textContent = "";
        return true;
    }
}

function validarConfirmarSenha() {
    const senha = document.getElementById("senha").value;
    const confirmar = document.getElementById("confirmarSenha").value;
    const erroConfirmar = document.getElementById("erroConfirmarSenha");

    if (senha !== confirmar) {
        erroConfirmar.textContent = "As senhas não coincidem.";
        return false;
    } else {
        erroConfirmar.textContent = "";
        return true;
    }
}

function validarCPF(cpf) {
    cpf = cpf.replace(/[^\d]+/g, '');
    if (cpf.length !== 11 || /^(\d)\1+$/.test(cpf)) return false;

    let soma = 0;
    for (let i = 0; i < 9; i++) soma += parseInt(cpf.charAt(i)) * (10 - i);
    let resto = (soma * 10) % 11;
    if (resto === 10 || resto === 11) resto = 0;
    if (resto !== parseInt(cpf.charAt(9))) return false;

    soma = 0;
    for (let i = 0; i < 10; i++) soma += parseInt(cpf.charAt(i)) * (11 - i);
    resto = (soma * 10) % 11;
    if (resto === 10 || resto === 11) resto = 0;
    return resto === parseInt(cpf.charAt(10));
}

function buscarEndereco() {
    const cep = document.getElementById('cep').value.replace(/\D/g, '');
    if (cep.length !== 8) return;

    fetch(`https://viacep.com.br/ws/${cep}/json/`)
        .then(response => response.json())
        .then(data => {
            if (!data.erro) {
                document.getElementById('endereco').value = data.logradouro;
                document.getElementById('bairro').value = data.bairro;
            } else {
                alert('CEP não encontrado!');
            }
        })
        .catch(() => alert('Erro ao buscar o CEP'));
}

function validarFormulario(event) {
    const emailValido = validarEmail();
    const senhaValida = validarSenha();
    const confirmacaoValida = validarConfirmarSenha();
    const cpfValido = validarCPF(document.getElementById("cpf").value);

    if (!emailValido || !senhaValida || !confirmacaoValida || !cpfValido) {
        if (!cpfValido) alert("CPF inválido!");
        event.preventDefault();
    }
}

document.addEventListener("DOMContentLoaded", () => {
    document.getElementById("cep").addEventListener("input", buscarEndereco);

    const params = new URLSearchParams(window.location.search);
    const msgDiv = document.getElementById("mensagem");
    if (params.has("erro")) {
        msgDiv.style.color = "red";
        msgDiv.textContent = params.get("erro");
    }
    if (params.has("sucesso")) {
        msgDiv.style.color = "green";
        msgDiv.textContent = params.get("sucesso");
    }
});
