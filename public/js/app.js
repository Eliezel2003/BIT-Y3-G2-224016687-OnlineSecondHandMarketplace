// MOBILE MENU

const menuBtn = document.querySelector("#menuBtn");
const navLinks = document.querySelector("#navLinks");

menuBtn.addEventListener("click", function () {
    navLinks.classList.toggle("active");
});


// PRODUCT SEARCH

const searchInput = document.querySelector("#searchInput");
const productCards = document.querySelectorAll(".product-card");
const noResults = document.querySelector("#noResults");

searchInput.addEventListener("input", function () {

    const searchValue = searchInput.value.toLowerCase();

    let found = 0;

    productCards.forEach(function (card) {

        const productName =
            card.querySelector("h3").textContent.toLowerCase();

        if (productName.includes(searchValue)) {

            card.style.display = "block";
            found++;

        } else {

            card.style.display = "none";

        }

    });

    noResults.hidden = found !== 0;

});
// ==================================
// LIVE PRODUCT SEARCH USING FETCH API
// ==================================

document.addEventListener("DOMContentLoaded", function () {

    const searchInput = document.querySelector("#searchInput");
    const productContainer = document.querySelector("#productContainer");
    const searchStatus = document.querySelector("#searchStatus");

    // Stop if this page does not contain the search elements.
    if (!searchInput || !productContainer || !searchStatus) {
        return;
    }

    let searchTimeout;

    searchInput.addEventListener("input", function () {

        clearTimeout(searchTimeout);

        const keyword = searchInput.value.trim();

        searchTimeout = setTimeout(function () {

            searchProducts(keyword);

        }, 300);

    });


    async function searchProducts(keyword) {

        searchStatus.textContent = "Searching products...";

        try {

            const response = await fetch(
                "api/search.php?q=" + encodeURIComponent(keyword)
            );

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || "Search failed.");
            }

            displayProducts(data.products);

            searchStatus.textContent =
                data.count + " product(s) found.";

        } catch (error) {

            console.error("Search error:", error);

            searchStatus.textContent =
                "Unable to search products. Please try again.";

        }

    }


    function displayProducts(products) {

        productContainer.replaceChildren();

        if (products.length === 0) {

            const message = document.createElement("p");

            message.textContent = "No products found.";

            productContainer.appendChild(message);

            return;
        }

        products.forEach(function (product) {

            const card = document.createElement("div");

            card.className = "action-card";

            const title = document.createElement("h2");
            title.textContent = product.title;

            const description = document.createElement("p");
            description.textContent = product.description;

            const price = document.createElement("p");
            price.textContent =
                "Price: " +
                Number(product.price).toLocaleString() +
                " RWF";

            const category = document.createElement("p");
            category.textContent = "Category: " + product.category;

            const seller = document.createElement("p");
            seller.textContent = "Seller: " + product.username;

            card.append(
                title,
                description,
                price,
                category,
                seller
            );

            productContainer.appendChild(card);

        });

    }

});