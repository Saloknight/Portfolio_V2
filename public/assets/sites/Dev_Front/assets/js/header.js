//Sélectionne les éléments voulu du document
const header = document.querySelector("header");
const menu = header.querySelector(".menu");
const nav = menu.querySelector("nav");
const hbg = menu.querySelector(".hbg");
const logo = menu.querySelector("#logo");

//Écoute le hamburger pour ajouter/retirer la classe 'unactive' de la 'nav'
hbg.addEventListener("click", (e) => {
  e.preventDefault();
  nav.classList.toggle("unactive");
});

//Écoute le scroll et agit sur la classe de header et la source du SVG du logo
//Les comportements sont définis dans le CSS à la classe "scrolled"
window.addEventListener("scroll", (e) => {
  const scrollY = window.scrollY;
  const path = "assets/img/logo.svg";
  const newPath = "assets/img/logo-black.svg";

  window.requestAnimationFrame(() => {
    if (window.scrollY > 75) {
      header.classList.add("scrolled");
      logo.src = newPath;
    } else {
      header.classList.remove("scrolled");
      logo.src = path;
    }
  });
});
