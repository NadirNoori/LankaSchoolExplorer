
const searchInput = document.getElementById("districtSearch");
const clearButton = document.getElementById("clearSearch");
const districtCards = document.querySelectorAll(".district-card");
const noResults = document.getElementById("noResults");

if (searchInput && clearButton && noResults) {

    searchInput.addEventListener("input", function () {

        const searchValue = this.value.toLowerCase().trim();
        let visibleCount = 0;

        districtCards.forEach(card => {
            const district = card.dataset.district;

            if (district.includes(searchValue)) {
                card.style.display = "";
                visibleCount++;
            } else {
                card.style.display = "none";
            }
        });

        noResults.style.display = visibleCount === 0 ? "block" : "none";
        clearButton.style.display = searchValue ? "block" : "none";
    });

    clearButton.addEventListener("click", function () {
        searchInput.value = "";
        searchInput.dispatchEvent(new Event("input"));
        searchInput.focus();
    });
}
