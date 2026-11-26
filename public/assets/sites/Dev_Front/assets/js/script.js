/////////////////////////////HEADER///////////////////////////////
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

//////////////////////////SLIDER//////////////////////////////////
function sliderFading(_options = {}) {
  const slider = document.querySelector(".slider-fading");
  if (!slider) return;

  const track = slider.querySelector(".slides-track");
  if (!track) return; // ⛔ obligatoire pour glisser

  const slides = track.querySelectorAll(".slide");
  if (!slides.length) return;

  const options = { time: 5, puces: false, autoplay: false, ..._options };

  let index = 0;
  let puces = null;
  let timeout = null;

  arrows();
  if (options.puces) setPuces();
  if (options.autoplay) autoplay();
  shiftSlide(0);

  // -------------------------
  // FONCTIONS
  // -------------------------

  function shiftSlide(_index) {
    index = _index;

    // boucle
    if (index > slides.length - 1) index = 0;
    if (index < 0) index = slides.length - 1;

    // ✅ glissement (au lieu de visible/opacity)
    track.style.transform = `translateX(-${index * 100}%)`;

    // puces active
    if (options.puces && puces) {
      puces.forEach((p, i) => p.classList.toggle("active", i === index));
    }
  }

  function autoplay() {
    timeout = setTimeout(() => {
      shiftSlide(index + 1);
      autoplay();
    }, options.time * 1000);
  }

  function pause() {
    if (!options.autoplay) return;
    clearTimeout(timeout);
    autoplay();
  }

  function arrows() {
    const arrowsContainer = slider.querySelector(".arrows");
    if (!arrowsContainer) return;

    const arrows = arrowsContainer.querySelectorAll(".arrow");
    if (!arrows.length) return;

    arrows.forEach((arrow) => {
      arrow.addEventListener("click", (e) => {
        e.preventDefault();
        pause();

        if (arrow.classList.contains("left")) {
          shiftSlide(index - 1);
        } else {
          shiftSlide(index + 1);
        }
      });
    });
  }

  function setPuces() {
    const pucesContainer = document.createElement("div");
    pucesContainer.classList.add("puces-wrapper");

    const fragment = document.createDocumentFragment();

    for (let i = 0; i < slides.length; i++) {
      const div = document.createElement("div");
      div.classList.add("puce");
      div.dataset.index = i;
      fragment.append(div);
    }

    pucesContainer.append(fragment);
    slider.append(pucesContainer);

    puces = pucesContainer.querySelectorAll(".puce");

    pucesContainer.addEventListener("click", (e) => {
      const clicked = e.target;
      if (!clicked.classList.contains("puce")) return;

      pause();
      shiftSlide(Number(clicked.dataset.index));
    });
  }
}

sliderFading({ puces: true, autoplay: true, time: 5 });

///////////////////////////PROJETS////////////////////////////////
const menuItems = document.querySelectorAll(".menu_sel li");
const projects = document.querySelectorAll(".prjt_img img");

menuItems.forEach((item) => {
  item.addEventListener("click", function (e) {
    e.preventDefault();

    // --- 1. Gestion de la classe Active ---
    document.querySelector(".menu_sel li.activeP").classList.remove("activeP");
    this.classList.add("activeP");

    // --- 2. Gestion du Filtrage ---
    // On récupère le nom de la catégorie (ex: "BRANDING" -> "branding")
    const filterValue = this.innerText.toLowerCase().trim();

    projects.forEach((img) => {
      // Si on clique sur "TOUT", on affiche tout
      if (filterValue === "tout") {
        img.style.display = "inline-block";
      }
      // Sinon, on vérifie si l'image possède la classe correspondante
      else if (img.classList.contains(filterValue)) {
        img.style.display = "inline-block";
      }
      // Sinon, on cache l'image
      else {
        img.style.display = "none";
      }
    });
  });
});
