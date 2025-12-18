document.addEventListener("DOMContentLoaded", function () {
    const popup = document.getElementById("popup");
    const popupTitle = document.getElementById("popup-title");
    const popupText = document.getElementById("popup-text");
    const popupGallery = document.getElementById("popup-gallery");
    const closeBtn = document.getElementById("close-btn");

    document.querySelectorAll(".popup-trigger").forEach(item => {
        item.addEventListener("click", () => {

            popupTitle.textContent = item.dataset.title;
            popupText.textContent = item.dataset.text;

            popupGallery.innerHTML = "";
            let imgs = item.dataset.img.split(",");

            imgs.forEach(src => {
                const img = document.createElement("img");
                img.src = src.trim();
                popupGallery.appendChild(img);
            });

            popup.classList.add("show");
        });
    });

    // klik area luar popup
    popup.addEventListener("click", function (e) {
        if (e.target === popup) {
            popup.classList.remove("show");
        }
    });

    // klik tombol X
    closeBtn.addEventListener("click", () => {
        popup.classList.remove("show");
    });
});

// SEARCH FUNCTION
document.getElementById("searchInput")?.addEventListener("keyup", function () {
  const input = this.value.toUpperCase();
  const cards = document.querySelectorAll(".product-card");

  cards.forEach(function (card) {
    const text = card.textContent || card.innerText;

    if (text.toUpperCase().indexOf(input) > -1) {
      card.style.display = "";
    } else {
      card.style.display = "none";
    }
  });
});

function searchProduct() {
  const input = document.getElementById("searchInput").value.toLowerCase();
  const cards = document.querySelectorAll(".product-card");

  cards.forEach(card => {
    const text = card.innerText.toLowerCase();
    if (text.includes(input)) {
      card.style.display = "block";
    } else {
      card.style.display = "none";
    }
  });
}

