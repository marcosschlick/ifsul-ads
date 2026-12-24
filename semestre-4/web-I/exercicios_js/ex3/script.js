const btnNoticias = document.querySelector("#btnNoticias");
const btnParceiros = document.querySelector("#btnParceiros");
const noticias = document.querySelector("#noticias");
const parceiros = document.querySelector("#parceiros");
let noticiasIsVisible = false;
let parceirosIsVisible = false;

btnNoticias.onclick = function () {
  if (noticiasIsVisible) {
    noticias.style.display = "none";
    noticiasIsVisible = false;
  } else {
    noticias.style.display = "block";
    noticiasIsVisible = true;
  }
};

btnParceiros.onclick = function () {
  if (parceirosIsVisible) {
    parceiros.style.display = "none";
    parceirosIsVisible = false;
  } else {
    parceiros.style.display = "block";
    parceirosIsVisible = true;
  }
};

// fonte
const body = document.querySelector("body");
const btnAumentarFonte = document.querySelector("#aumentarFonte");
const btnFonteOriginal = document.querySelector("#normalFonte");
const btnDiminuirFonte = document.querySelector("#diminuirFonte");

btnAumentarFonte.onclick = function () {
  body.style.fontSize = "18px";
};

btnFonteOriginal.onclick = function () {
  body.style.fontSize = "16px";
};

btnDiminuirFonte.onclick = function () {
  body.style.fontSize = "14px";
};

// alto contraste
const link = document.querySelector("#link");
const btnAltoContrasteOn = document.querySelector("#altoContrasteOn");
const btnAltoContrasteOff = document.querySelector("#altoContrasteOff");

btnAltoContrasteOn.onclick = function () {
  body.style.backgroundColor = "#000000ff";
  body.style.color = "#d98d00ff";
  link.style.color = "#d98d00ff";
};

btnAltoContrasteOff.onclick = function () {
  body.style.backgroundColor = "#d90000";
  body.style.color = "#ffffff";
  link.style.color = "#ffffff";
};

// veja mais
const btnVejaMais = document.querySelector("#link");

btnVejaMais.onmouseover = function () {
  btnVejaMais.style.textDecoration = "none";
};

btnVejaMais.onmouseout = function () {
  btnVejaMais.style.textDecoration = "underline";
};
