document.getElementById("formLogin").addEventListener("submit", function(e){
    e.preventDefault();

    const usuario = document.getElementById("usuario").value.trim();
    const senha = document.getElementById("senha").value.trim();
    const mensagem = document.getElementById("mensagem");

    mensagem.textContent = "";

    if(usuario === "" || senha === "") {
        mensagem.textContent = "Preencha todos os campos.";
        return;
    }

    const urlEncodedData = `usuario=${encodeURIComponent(usuario)}&senha=${encodeURIComponent(senha)}`;

    fetch("../php/logins.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: urlEncodedData 
    })
    .then(res => res.json())
    .then(data => {

        if (data.redirect_to_2fa) {
            // senha correta → manda para tela 2FA
            window.location.href = `../paginas/verificacao_seguranca.html?campo=${data.campo}`;
            return;
        }

        if (!data.sucesso) {
            // mensagem de erro (usuário não encontrado ou senha incorreta)
            mensagem.textContent = data.erro;
            return;
        }

    })
    .catch(err => {
        mensagem.textContent = "Erro na conexão com o servidor.";
        console.error(err);
    });
});
