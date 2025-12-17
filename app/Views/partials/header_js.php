<script>
document.addEventListener("DOMContentLoaded", () => {
  const burgerBtn = document.getElementById("burgerBtn");
  const mobileMenu = document.getElementById("mobileMenu");

  if (!burgerBtn || !mobileMenu) return;

  // Ouvrir / fermer avec le bouton
  burgerBtn.addEventListener("click", (e) => {
    e.stopPropagation(); // évite que le click "remonte" au document
    mobileMenu.classList.toggle("hidden");
  });

  // Empêcher le click dans le menu de le fermer
  mobileMenu.addEventListener("click", (e) => {
    e.stopPropagation();
  });

  // Click n'importe où ailleurs => fermer
  document.addEventListener("click", () => {
    if (!mobileMenu.classList.contains("hidden")) {
      mobileMenu.classList.add("hidden");
    }
  });

  //  touche ESC pour fermer
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      mobileMenu.classList.add("hidden");
    }
  });
});
</script>
