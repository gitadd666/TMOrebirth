document.addEventListener("DOMContentLoaded", function () {
    const searchForm = document.getElementById("searchForm");
    const searchInput = document.getElementById("mangaSearch");
    const cards = document.querySelectorAll(".card");
    const noResults = document.getElementById("noResults");

    searchForm.addEventListener("submit", function (event) {
        event.preventDefault();
    });

    searchInput.addEventListener("input", function () {
        const searchText = searchInput.value.trim().toLowerCase();
        let visibleCards = 0;

        cards.forEach(function (card) {
            const title = card.querySelector("h3").textContent.toLowerCase();
            const cardContainer = card.closest("a") || card;
            const matchesSearch = title.includes(searchText);

            cardContainer.style.display = matchesSearch ? "" : "none";

            if (matchesSearch) {
                visibleCards++;
            }
        });

        noResults.style.display = visibleCards === 0 ? "block" : "none";
    });
});
