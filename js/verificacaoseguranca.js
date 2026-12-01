document.addEventListener('DOMContentLoaded', () => {
    const inputSeguranca = document.getElementById("inputSeguranca");
    const mensagem = document.getElementById("mensagem");

    if (inputSeguranca && !inputSeguranca.placeholder) {
        inputSeguranca.placeholder = "Informe o dado solicitado";
    }

    document.getElementById("formSeguranca").addEventListener("submit", function(e){
        e.preventDefault();

        const resposta = inputSeguranca.value.trim();
        mensagem.textContent = "";

        if(resposta === "") {
            mensagem.textContent = "Por favor, preencha o campo solicitado.";
            return;
        }
        
        const urlEncodedData = `resposta_seguranca=${encodeURIComponent(resposta)}`;

        fetch("../php/processar_seguranca.php", {
            method: "POST",
            headers: {"Content-Type": "application/x-www-form-urlencoded"},
            body: urlEncodedData
        })
        .then(res => res.json())
        .then(data => {
            if (data.sucesso) {
                window.location.href = "../index.php";
            } else {
                mensagem.textContent = data.erro || "Resposta de segurança incorreta.";
            }
        })
        .catch(err => {
            mensagem.textContent = "Erro na conexão com o servidor de segurança.";
            console.error(err);
        });
    });
});
