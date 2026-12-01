(function (Drupal, once) {
  Drupal.behaviors.portalBudaya = {
    attach(context) {
      // Mobile navigation
      once("portal-menu", "[data-menu-toggle]", context).forEach((button) => {
        button.addEventListener("click", () => {
          const navigation = document.querySelector("[data-main-navigation]");
          const isOpen = navigation.classList.toggle("is-open");

          button.setAttribute("aria-expanded", String(isOpen));
          button.textContent = isOpen ? "×" : "☰";
        });
      });
    },
  };
})(Drupal, once);
