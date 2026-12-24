const paragrafo1 = document.querySelector(".paragrafo1");
const paragrafo2 = document.querySelector("#paragrafo2");
const inputNome = document.querySelector("#inputnome");
const spanNome = document.querySelector("#spannome");

paragrafo1.onclick = function () {
  let nome = prompt("Informe seu nome");
  paragrafo2.innerHTML = "<b>Bem vindo</b> " + nome;
};

paragrafo2.onclick = function () {
  console.log(Math.random() * 10);
};

inputNome.onfocus = function () {
  let text = inputNome.value;
  if (text == "Informe seu nome") {
    inputNome.value = "";
  }
};

inputNome.onblur = function () {
  let oldValue = spanNome.textContent;
  spanNome.innerHTML = oldValue += inputNome.value;
};

paragrafo1.onmouseover = function () {
  paragrafo1.style.backgroundColor = "black";
};

paragrafo1.onmouseout = function () {
  paragrafo1.style.backgroundColor = "rgba(0, 0, 92, 0.8)";
};
