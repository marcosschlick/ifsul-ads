const inputNome = document.querySelector("#texto");
const btnGoleiro = document.querySelector("#goleiro");
const btnFixo = document.querySelector("#fixo");
const btnAlaEsq = document.querySelector("#alaEsq");
const btnAlaDir = document.querySelector("#alaDir");
const btnPivo = document.querySelector("#pivo");
const labelGoleiro = document.querySelector("#tdGoleiro");
const labelFixo = document.querySelector("#tdFixo");
const labelAlaEsq = document.querySelector("#tdAlaEsq");
const labelAlaDir = document.querySelector("#tdAlaDir");
const labelPivo = document.querySelector("#tdPivo");

btnGoleiro.onclick = function () {
  let nome = inputNome.value;
  if (nome != "") {
    labelGoleiro.innerHTML = `Goleiro: ${nome}`;
  }
};

btnFixo.onclick = function () {
  let nome = inputNome.value;
  if (nome != "") {
    labelFixo.innerHTML = `Fixo: ${nome}`;
  }
};

btnAlaEsq.onclick = function () {
  let nome = inputNome.value;
  if (nome != "") {
    labelAlaEsq.innerHTML = `Ala Esquerda: ${nome}`;
  }
};

btnAlaDir.onclick = function () {
  let nome = inputNome.value;
  if (nome != "") {
    labelAlaDir.innerHTML = `Ala Direta: ${nome}`;
  }
};

btnPivo.onclick = function () {
  let nome = inputNome.value;
  if (nome != "") {
    labelPivo.innerHTML = `Pivô: ${nome}`;
  }
};
