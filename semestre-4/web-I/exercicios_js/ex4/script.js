// alterar lâmpada
const imagemLampada = document.querySelector("#imagem_lampada");

imagemLampada.onmouseover = function () {
  imagemLampada.src = "lampada_on.png";
};

imagemLampada.onmouseout = function () {
  imagemLampada.src = "lampada_off.png";
};

// cpf (seja lá o que tenha que fazer)
const inputCpf = document.querySelector("#input_cpf");
const labelCpf = document.querySelector("#label_cpf");

inputCpf.onchange = function () {
  let cpf = inputCpf.value;
  labelCpf.innerHTML = cpf;
};

// calculadora
const inputNumero1 = document.querySelector("#inputNumero1");
const inputNumero2 = document.querySelector("#inputNumero2");
const spanNumero1 = document.querySelector("#numero1");
const spanNumero2 = document.querySelector("#numero2");
const spanOperador = document.querySelector("#operador");
const spanResultado = document.querySelector("#resultado");
const btnSomar = document.querySelector("#btnSomar");
const btnSubtrair = document.querySelector("#btnSubtrair");
const btnMultiplicar = document.querySelector("#btnMultiplicar");
const btnDividir = document.querySelector("#btnDividir");
let numero1 = 1;
let numero2 = 2;

inputNumero1.onchange = function () {
  let numero = inputNumero1.value;
  if (!isNaN(numero)) {
    numero1 = Number(numero);
    spanNumero1.innerHTML = numero;
  }
};

inputNumero2.onchange = function () {
  let numero = Number(inputNumero2.value);
  if (!isNaN(numero)) {
    numero2 = numero;
    spanNumero2.innerHTML = numero;
  }
};

btnSomar.onclick = function () {
  spanOperador.innerHTML = "+";
  spanResultado.innerHTML = numero1 + numero2;
};

btnSubtrair.onclick = function () {
  spanOperador.innerHTML = "-";
  spanResultado.innerHTML = numero1 - numero2;
};

btnMultiplicar.onclick = function () {
  spanOperador.innerHTML = "*";
  spanResultado.innerHTML = numero1 * numero2;
};

btnDividir.onclick = function () {
  spanOperador.innerHTML = "/";
  spanResultado.innerHTML = numero1 / numero2;
};
