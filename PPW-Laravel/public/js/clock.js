function updateClock() {
  var el = document.getElementById("local-time");
  if (!el) return;
  var time = new Intl.DateTimeFormat("en-GB", {
    hour: "2-digit",
    minute: "2-digit",
    timeZone: "Europe/Copenhagen"
  }).format(new Date());
  el.textContent = time + " · Odense, DK";
}
updateClock();
setInterval(updateClock, 30000);
