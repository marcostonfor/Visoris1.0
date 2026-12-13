/* const FIGURE = document.querySelectorAll(".figure");
const BARICONS = document.querySelector("#icons_bar");
const OPENNAV = document.querySelector("#openbarbtn");
const NAV = document.querySelector("nav");

class Figures {
    /**
     * @description Cada vez que uses `Figures` obtendras un icono para el menu.
     * @param {string} _icon - Ruta al archivo svg del icono
     
    constructor(icon) {
        this.icon = icon;
    }

    render(identity) {
        return `
                <div class="figure" id="${identity}">
                    <img src="${this.icon}" alt="editor">
                </div>
                `;
    }
}

function Icons(icon, identity) {
    const ICON = new Figures(icon);
    if (BARICONS) {
        BARICONS.innerHTML += ICON.render(identity);
    }
}
Icons.prototype = Figures;
const editor = new Icons("./img/journal-bookmark.svg", "editor");
const upload = new Icons("./img/upload.svg", "upload");

document.addEventListener("DOMContentLoaded", () => {
    FIGURE.forEach((e) => {
        e.addEventListener('onmouseover', () => {
            NAV.style.width = '21vw';
        });
    });
}); */

const BARICONS = document.querySelector("#icons_bar");
const MENUBAR = document.querySelector("#menu_bar");
const OPENNAV = document.querySelector("#openbarbtn");
const NAV = document.querySelector("nav");

class Figures {
    /**
     * @description Cada vez que uses `Figures` obtendrás un icono para el menú.
     * @param {string} icon - Ruta al archivo svg del icono
     */
    constructor(icon) {
        this.icon = icon;
    }

    render(identity) {
        return `
            <div class="figure" id="${identity}">
                <img src="${this.icon}" alt="${identity}">
            </div>
        `;
    }
}

function addIcon(icon, identity) {
    const figure = new Figures(icon);
    if (BARICONS) {
        BARICONS.insertAdjacentHTML("beforeend", figure.render(identity));
    }
}

addIcon("./img/journal-bookmark.svg", "editor");
addIcon("./img/upload.svg", "upload");

document.addEventListener("DOMContentLoaded", () => {
    // Seleccionamos .figure DESPUÉS de haberlos creado en el DOM
    const figures = document.querySelectorAll(".figure");

    /*     figures.forEach((figure) => {
            figure.addEventListener("mouseenter", () => {
                if (NAV) {
                    NAV.style.width = "21vw";
                }
            });
        }); */
});

class Menu {
    constructor() {
        this.bar = document.querySelector("#menu_bar");
    }

    render(icon, label, target, title) {
        const img = `<img src="${icon}" alt="${label}">`;
        return `<h4>${img}
        <a href="${target}">${title}</a>
        </h4>`;
    }

}

function addSection(icon, label, target, title) {
    const section = new Menu();
    if (MENUBAR) {
        MENUBAR.insertAdjacentHTML("beforeend", section.render(icon, label, target, title));
    }
}

addSection("./img/journal-bookmark.svg", "editor", "#", "Editor de texto.");
addSection("./img/upload.svg", "upload", "#", "Subir páginas.");