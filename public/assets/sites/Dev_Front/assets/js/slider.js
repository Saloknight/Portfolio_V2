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
