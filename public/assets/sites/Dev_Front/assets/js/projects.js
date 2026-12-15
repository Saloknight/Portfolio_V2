
const menuItems = document.querySelectorAll('.menu_sel li');
const projects = document.querySelectorAll('.prjt_img img');

menuItems.forEach(item => {
    item.addEventListener('click', function(e) {
        e.preventDefault();

        // --- 1. Gestion de la classe Active ---
        document.querySelector('.menu_sel li.active').classList.remove('active');
        this.classList.add('active');

        // --- 2. Gestion du Filtrage ---
        // On récupère le nom de la catégorie (ex: "BRANDING" -> "branding")
        const filterValue = this.innerText.toLowerCase().trim();

        projects.forEach(img => {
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