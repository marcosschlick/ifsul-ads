const categorias = document.getElementById("categorias");
const menuCategorias = document.getElementById("menu_categorias");

if (categorias && menuCategorias) {
  categorias.onmouseover = function () {
    menuCategorias.style.display = "block";
  };

  categorias.onmouseout = function () {
    menuCategorias.style.display = "none";
  };
}

const dataProcesso = new Date("2025-12-18");
const hoje = new Date();
const diferenca = dataProcesso - hoje;
const diasRestantes = Math.ceil(diferenca / (1000 * 60 * 60 * 24));

const elementoDias = document.getElementById("dias_restantes");
if (elementoDias) {
  elementoDias.textContent = `Faltam ${diasRestantes} dias`;
}

const depoimentos = document.querySelectorAll(".depoimento");
const anteriorBtn = document.getElementById("anterior");
const proximoBtn = document.getElementById("proximo");
let depoimentoAtual = 0;

function mostrarDepoimento(index) {
  depoimentos.forEach((depoimento) => {
    depoimento.classList.remove("ativo");
  });
  depoimentos[index].classList.add("ativo");
}

if (anteriorBtn && proximoBtn) {
  anteriorBtn.onclick = function () {
    depoimentoAtual--;
    if (depoimentoAtual < 0) {
      depoimentoAtual = depoimentos.length - 1;
    }
    mostrarDepoimento(depoimentoAtual);
  };

  proximoBtn.onclick = function () {
    depoimentoAtual++;
    if (depoimentoAtual >= depoimentos.length) {
      depoimentoAtual = 0;
    }
    mostrarDepoimento(depoimentoAtual);
  };

  setInterval(function () {
    depoimentoAtual++;
    if (depoimentoAtual >= depoimentos.length) {
      depoimentoAtual = 0;
    }
    mostrarDepoimento(depoimentoAtual);
  }, 5000);
}

const formNoticia = document.getElementById("form_noticia");
if (formNoticia) {
  formNoticia.onsubmit = function (event) {
    event.preventDefault();
    alert("Notícia enviada com sucesso!");
    formNoticia.reset();
  };
}

function mostrarDepoimento(index) {
  depoimentos.forEach((depoimento) => {
    depoimento.style.opacity = 0;
    depoimento.classList.remove("ativo");
  });

  setTimeout(() => {
    depoimentos[index].classList.add("ativo");
    depoimentos[index].style.opacity = 1;
  }, 300);
}

document.addEventListener("DOMContentLoaded", function () {
  const noticias = document.querySelectorAll(
    ".noticia_pequena, .noticia_categoria"
  );
  noticias.forEach((noticia, index) => {
    noticia.style.opacity = 0;
    noticia.style.transform = "translateY(20px)";
    setTimeout(() => {
      noticia.style.transition = "opacity 0.5s, transform 0.5s";
      noticia.style.opacity = 1;
      noticia.style.transform = "translateY(0)";
    }, index * 100);
  });
});
