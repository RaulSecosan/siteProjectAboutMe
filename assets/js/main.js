
$(function () {
  // === GALERIE FOTO ===
  $(".gallery-thumb").on("click", function () {
    const fullSrc = $(this).data("full");
    $("#galleryModalImg").attr("src", fullSrc);

    const modalElement = document.getElementById("galleryModal");
    if (modalElement) {
      const modal = new bootstrap.Modal(modalElement);
      modal.show();
    }
  });

  // === FORMULAR CONTACT (simulare trimitere) ===
  $("#contactForm").on("submit", function (e) {
    e.preventDefault();
    $("#formMessage").removeClass("d-none");
    this.reset();
  });
});
