//szar csicska pizzak
const menuProducts = {
    pizzak: [
        {
            name: "Margherita Classica",
            price: 2490,
            image: "141f2ed8-597a-47e0-8365-ca0a81fb0192.png",
            description: "San Marzano paradicsom, mozzarella di bufala, bazsalikom, extra szűz olívaolaj."
        },
        {
            name: "Quattro Formaggi",
            price: 3290,
            image: "fuevlm.png",
            description: "Füstölt mozzarella, krémes gorgonzola, lágy ricotta és friss parmezán."
        },
        {
            name: "Prosciutto di Parma",
            price: 3690,
            image: "prprppp_pizza.png",
            description: "Érlelt pármai sonka, rukkola, parmezán forgácsok, mozzarella, paradicsomszósz."
        },
        {
            name: "Diavola",
            price: 3190,
            image: "fuefasz_pizza.png",
            description: "Csípős olasz szalámi, chili pehely, mozzarella, paradicsomszósz."
        },
        {
            name: "Tartufo e Funghi",
            price: 3890,
            image: "nagypizza.png",
            description: "Szarvasgomba krém, erdei gombák, mozzarella, friss petrezselyem."
        },
        {
            name: "Vegetariana",
            price: 2990,
            image: "pizza.png",
            description: "Grillezett cukkini, padlizsán, kaliforniai paprika, fekete olívabogyó, mozzarella."
        }
    ],
    //szar csicska italok
    italok: [
        {
            name: "Kóla",
            price: 690,
            image: "cola.svg",
            description: "Hideg, szénsavas üdítőital, 0,5 l."
        },
        {
            name: "Narancslé",
            price: 790,
            image: "narancsle.svg",
            description: "Frissítő narancsital, 0,5 l."
        },
        {
            name: "Ásványvíz",
            price: 490,
            image: "asvanyviz.svg",
            description: "Szénsavas ásványvíz, 0,5 l."
        }
    ]
};
//csicska logikai menet 
const menuGrid = document.getElementById("menu-items");
const categoryButtons = document.querySelectorAll(".categories [data-category]");
const priceFormatter = new Intl.NumberFormat("hu-HU");

function renderMenu(category) {
    const products = menuProducts[category];

    if (!products) {
        throw new Error(`Ismeretlen ételkategória: ${category}`);
    }

    const cards = products.map((product) => {
        const card = document.createElement("article");
        card.className = "menu-card";

        const image = document.createElement("img");
        image.src = product.image;
        image.alt = product.name;
        image.loading = "lazy";

        const content = document.createElement("div");
        content.className = "menu-content";

        const title = document.createElement("div");
        title.className = "menu-title";

        const name = document.createElement("h2");
        name.textContent = product.name;

        const price = document.createElement("strong");
        price.textContent = `${priceFormatter.format(product.price)} Ft`;

        const description = document.createElement("p");
        description.textContent = product.description;

        title.append(name, price);
        content.append(title, description);
        card.append(image, content);

        return card;
    });

    menuGrid.replaceChildren(...cards);

    categoryButtons.forEach((button) => {
        const isActive = button.dataset.category === category;
        button.classList.toggle("selected", isActive);
        button.setAttribute("aria-pressed", String(isActive));
    });
}

categoryButtons.forEach((button) => {
    button.addEventListener("click", () => {
        renderMenu(button.dataset.category);
    });
});

renderMenu("pizzak");
//faszomat ebbe a reszebe a nagy resze tab azt se tom mi ez