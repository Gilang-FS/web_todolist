document.addEventListener("DOMContentLoaded", () => {
  const popup = document.getElementById("popup-task");

  if (!popup) return;

  // pakai EVENT DELEGATION (AMAN MESKI SIDEBAR DI-PARTIAL)
  document.body.addEventListener("click", (e) => {
    if (
      e.target.classList.contains("add-task") ||
      e.target.closest(".add-task-inline")
    ) {
      e.preventDefault();
      popup.style.display = "flex";
    }

    if (e.target.classList.contains("close") || e.target === popup) {
      popup.style.display = "none";
    }
  });
});
