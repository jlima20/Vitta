document.addEventListener('DOMContentLoaded', () => {

  const form = document.getElementById('formDados');

  form.addEventListener('submit', (e) => {

    let pesoStr = document.getElementById('peso').value.trim();
    let alturaStr = document.getElementById('altura').value.trim();

    pesoStr = pesoStr.replace(',', '.');
    alturaStr = alturaStr.replace(',', '.');

    const peso = parseFloat(pesoStr);
    const altura = parseFloat(alturaStr);

    if (isNaN(peso) || peso <= 0) {
      alert('Por favor, informe um peso válido maior que zero.');
      e.preventDefault();
      return;
    }

    if (isNaN(altura) || altura <= 0) {
      alert('Por favor, informe uma altura válida maior que zero.');
      e.preventDefault();
      return;
    }

  });

});
