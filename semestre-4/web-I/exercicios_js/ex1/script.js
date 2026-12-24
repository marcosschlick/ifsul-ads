// exercício 1
const btnCliqueAqui = document.querySelector("#btnUm");
const btnPasseMouse = document.querySelector("#btnDois");
const btnPasseTireMouse = document.querySelector("#btnTres");

btnCliqueAqui.onclick = function () {
  alert("ao clicar");
};

btnPasseMouse.onmouseover = function () {
  alert("ao passar");
};

btnPasseTireMouse.onmouseout = function () {
  alert("ao passar e tirar");
};

// exercício 2
const inputNomeDigitado = document.querySelector("#inputExercicio2");
const btnEnviarNome = document.querySelector("#btnExercicio2");
const labelNome = document.querySelector("#paragrafoExercicio2");

btnEnviarNome.onclick = function () {
  let nome = inputNomeDigitado.value;
  if (nome != "") {
    labelNome.innerHTML = `Olá ${nome}!`;
  }
};

// exercício 3
const inputNumeroDigitado = document.querySelector("#inputExercicio3");
const btnEnviarNumero = document.querySelector("#btnExercicio3");
const labelNumero = document.querySelector("#paragrafoExercicio3");

btnEnviarNumero.onclick = function () {
  let numero = inputNumeroDigitado.value;
  if (Number(numero) != NaN) {
  }
  labelNumero.innerHTML = "";
  while (numero >= 1) {
    labelNumero.innerHTML += numero + " ";
    numero--;
  }
  labelNumero;
};

// exercício 4
const btnCorLetraAzul = document.querySelector("#exercicio4btn1");
const btnCorLetraVermelha = document.querySelector("#exercicio4btn2");
const btnCorFundoPreto = document.querySelector("#exercicio4btn3");
const btnCorFundoCinza = document.querySelector("#exercicio4btn4");
const btnTamanhoFonte20 = document.querySelector("#exercicio4btn5");
const paragrafoTrocarEstilo = document.querySelector("#paragrafoExercicio4");

btnCorLetraAzul.onclick = function () {
  paragrafoTrocarEstilo.style.color = "rgba(0, 0, 255, 1)";
};

btnCorLetraVermelha.onclick = function () {
  paragrafoTrocarEstilo.style.color = "rgba(255, 0, 0, 1)";
};

btnCorFundoPreto.onclick = function () {
  paragrafoTrocarEstilo.style.backgroundColor = "rgba(0, 0, 0, 1)";
};

btnCorFundoCinza.onclick = function () {
  paragrafoTrocarEstilo.style.backgroundColor = "rgba(100, 100, 100, 1)";
};

btnTamanhoFonte20.onclick = function () {
  paragrafoTrocarEstilo.style.fontSize = "20px";
};
