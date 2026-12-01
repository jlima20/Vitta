const cpfInput = document.querySelector('#cpf');

cpfInput.addEventListener('input', () => {
    let value = cpfInput.value;

    value = value.replace(/\D/g, '');

    if (value.length > 3 && value.length <= 6) {
        value = value.replace(/(\d{3})(\d+)/, '$1.$2');
    } else if (value.length > 6 && value.length <= 9) {
        value = value.replace(/(\d{3})(\d{3})(\d+)/, '$1.$2.$3');
    } else if (value.length > 9) {
        value = value.replace(/(\d{3})(\d{3})(\d{3})(\d+)/, '$1.$2.$3-$4');
    }

    cpfInput.value = value;
});

const cepInput = document.querySelector('#cep');

cepInput.addEventListener('input', () => {
    let value = cepInput.value;

    value = value.replace(/\D/g, '');

    if (value.length > 5) {
        value = value.replace(/(\d{5})(\d+)/, '$1-$2');
    }

    cepInput.value = value;
});

const celularInput = document.querySelector('#celular');

celularInput.addEventListener('input', () => {
    let value = celularInput.value;

    value = value.replace(/\D/g, '');

    if (value.length > 2 && value.length <= 7) {
        value = value.replace(/(\d{2})(\d+)/, '($1) $2');
    } else if (value.length > 7) {
        value = value.replace(/(\d{2})(\d{5})(\d+)/, '($1) $2-$3');
    }

    celularInput.value = value;
});



