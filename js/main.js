// Menü, Jahreszahl, Formular-Startzeit, Thema aus der Adresse vorwählen, dezentes Einblenden
(() => {
  const knopf = document.querySelector(".menue-knopf");
  const nav = document.getElementById("hauptnav");
  if (knopf && nav) {
    const schliessen = () => { nav.classList.remove("offen"); knopf.setAttribute("aria-expanded", "false"); };
    knopf.addEventListener("click", () => {
      const offen = nav.classList.toggle("offen");
      knopf.setAttribute("aria-expanded", String(offen));
      if (offen) nav.querySelector("a")?.focus();
    });
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && nav.classList.contains("offen")) { schliessen(); knopf.focus(); }
    });
    nav.addEventListener("click", (e) => { if (e.target.closest("a")) schliessen(); });
  }

  document.querySelectorAll("[data-jahr]").forEach((el) => { el.textContent = new Date().getFullYear(); });
  document.querySelectorAll("[data-start]").forEach((el) => { el.value = Math.floor(Date.now() / 1000); });

  const thema = new URLSearchParams(location.search).get("thema");
  const auswahl = document.getElementById("thema");
  if (thema && auswahl) {
    const opt = [...auswahl.options].find((o) => o.dataset.key === thema);
    if (opt) opt.selected = true;
  }

  const ziele = document.querySelectorAll(".kopfzeile, .register > *, .ablauf > *, .phasen > *, .gegner > *, .zweispaltig > *");
  if ("IntersectionObserver" in window && !matchMedia("(prefers-reduced-motion: reduce)").matches) {
    const io = new IntersectionObserver((eintraege) => {
      eintraege.forEach((e) => { if (e.isIntersecting) { e.target.classList.add("sichtbar"); io.unobserve(e.target); } });
    }, { rootMargin: "0px 0px -8% 0px" });
    ziele.forEach((el) => {
      if (el.getBoundingClientRect().top > innerHeight) { el.classList.add("einblenden"); io.observe(el); }
    });
  }
})();
