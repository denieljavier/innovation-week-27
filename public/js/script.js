(function () {
  "use strict";

  const dialog = document.querySelector("#info-dialog");
  const dialogTitle = document.querySelector("#dialog-title");
  const dialogContent = document.querySelector("#dialog-content");
  let returnFocusTo = null;

  function openDialog(title, message, detailsTemplate, trigger) {
    returnFocusTo = trigger;
    dialogTitle.textContent = title;
    dialogContent.replaceChildren();

    const note = document.createElement("p");
    note.textContent = message;
    dialogContent.append(note);

    if (detailsTemplate) {
      const details = detailsTemplate.content.cloneNode(true);
      dialog.classList.toggle("has-form-embed", Boolean(details.querySelector(".form-embed")));
      dialogContent.append(details);
    } else {
      dialog.classList.remove("has-form-embed");
    }

    dialog.showModal();
  }

  document.querySelectorAll(".competition-action").forEach((button) => {
    button.addEventListener("click", () => {
      const detailsTemplate = button.closest(".event-card").querySelector(".registration-details-template");
      openDialog(
        button.dataset.competitionName || "Competition",
        "Official guidelines and mechanics will be added here later.",
        detailsTemplate,
        button
      );
    });
  });

  document.querySelectorAll(".schedule-button").forEach((button) => {
    button.addEventListener("click", () => {
      openDialog(
        button.dataset.day || "Program schedule",
        "The detailed schedule for this day will be added here when it is ready.",
        null,
        button
      );
    });
  });

  document.querySelector(".dialog-close").addEventListener("click", () => dialog.close());
  dialog.addEventListener("click", (event) => {
    if (event.target === dialog) dialog.close();
  });
  dialog.addEventListener("close", () => {
    if (returnFocusTo instanceof HTMLElement) returnFocusTo.focus();
  });

  const menuButton = document.querySelector(".menu-toggle");
  const nav = document.querySelector("#primary-nav");
  menuButton.addEventListener("click", () => {
    const isOpen = menuButton.getAttribute("aria-expanded") === "true";
    menuButton.setAttribute("aria-expanded", String(!isOpen));
    menuButton.setAttribute("aria-label", isOpen ? "Open navigation" : "Close navigation");
    nav.classList.toggle("is-open", !isOpen);
  });

  nav.querySelectorAll("a").forEach((link) => link.addEventListener("click", () => {
    menuButton.setAttribute("aria-expanded", "false");
    menuButton.setAttribute("aria-label", "Open navigation");
    nav.classList.remove("is-open");
  }));

  const navLinks = [...document.querySelectorAll(".nav-link")];
  const sections = navLinks.map((link) => document.querySelector(link.getAttribute("href"))).filter(Boolean);
  if ("IntersectionObserver" in window) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        navLinks.forEach((link) => {
          const active = link.hash === `#${entry.target.id}`;
          link.classList.toggle("is-active", active);
          if (active) link.setAttribute("aria-current", "location");
          else link.removeAttribute("aria-current");
        });
      });
    }, { rootMargin: "-25% 0px -60% 0px" });
    sections.forEach((section) => observer.observe(section));
  }
})();
