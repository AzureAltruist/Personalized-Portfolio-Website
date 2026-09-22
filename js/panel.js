document.addEventListener("keydown", function (event) {
  if (event.key === "Escape" && window.location.hash) {
    window.location.hash = "";
  }
  // Escape & clicked outside panel to close
});
