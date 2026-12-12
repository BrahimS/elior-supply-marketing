/* Dotalix — content studio: repeaters, media pickers, search and dirty state. */
(function () {
  "use strict";

  const form = document.querySelector("[data-dx-form]");
  const savebar = document.querySelector("[data-dx-savebar]");
  const statusEl = document.querySelector("[data-dx-status]");
  let dirty = false;

  function setDirty(value) {
    dirty = value;
    if (savebar) savebar.classList.toggle("is-dirty", dirty);
    if (statusEl) {
      statusEl.textContent = dirty
        ? "Modifications non enregistrées"
        : "Aucune modification en cours";
    }
  }

  function markDirty() {
    if (form && !dirty) setDirty(true);
  }

  function rowTitle(row) {
    const input = row.querySelector(".dx-row__fields input[type=text], .dx-row__fields textarea");
    const title = row.querySelector(".dx-row__title");
    if (input && title && input.value.trim()) title.textContent = input.value.trim();
  }

  function normalize(text) {
    return (text || "")
      .toLowerCase()
      .normalize("NFD")
      .replace(/[\u0300-\u036f]/g, "")
      .replace(/\s+/g, " ")
      .trim();
  }

  document.addEventListener("input", function (event) {
    const row = event.target.closest(".dx-row");
    if (row) rowTitle(row);
    if (form && form.contains(event.target)) markDirty();
  });

  document.addEventListener("change", function (event) {
    if (form && form.contains(event.target)) markDirty();
  });

  if (form) {
    form.addEventListener("submit", function () {
      setDirty(false);
    });
  }

  window.addEventListener("beforeunload", function (event) {
    if (!dirty) return;
    event.preventDefault();
    event.returnValue = "";
  });

  /* Guided section navigation. */
  document.querySelectorAll("[data-dx-nav]").forEach(function (link) {
    link.addEventListener("click", function (event) {
      const target = document.getElementById("dx-" + link.dataset.dxNav);
      if (!target) return;
      event.preventDefault();
      target.open = true;
      target.scrollIntoView({ behavior: "smooth", block: "start" });
      if (window.history && history.replaceState) {
        history.replaceState(null, "", "#dx-" + link.dataset.dxNav);
      }
    });
  });

  /* Search across section titles, labels, help text and current values. */
  const search = document.querySelector("[data-dx-search]");
  const sections = Array.from(document.querySelectorAll(".dx-section"));
  const noResults = document.querySelector("[data-dx-no-results]");
  if (search && sections.length) {
    search.addEventListener("input", function () {
      const query = normalize(search.value);
      let visible = 0;

      sections.forEach(function (section) {
        const values = Array.from(section.querySelectorAll("input, textarea, select"))
          .map((field) => field.value)
          .join(" ");
        const hit = !query || normalize(section.textContent + " " + values).includes(query);
        section.classList.toggle("is-filtered-out", !hit);
        if (hit) {
          visible += 1;
          if (query) section.open = true;
        }
        const navItem = document.querySelector('[data-dx-nav-item="' + section.id.replace(/^dx-/, "") + '"]');
        if (navItem) navItem.classList.toggle("is-filtered-out", !hit);
      });

      if (noResults) noResults.hidden = visible !== 0;
    });
  }

  document.addEventListener("click", function (event) {
    const uiButton = event.target.closest("[data-dx-ui]");
    if (uiButton) {
      event.preventDefault();
      const open = uiButton.dataset.dxUi === "expand-all";
      sections.forEach(function (section) {
        if (!section.classList.contains("is-filtered-out")) section.open = open;
      });
      return;
    }

    const button = event.target.closest("[data-dx]");
    if (!button) return;
    const action = button.dataset.dx;
    const row = button.closest(".dx-row");

    if (action === "confirm") {
      if (!window.confirm(button.dataset.confirm)) event.preventDefault();
      return;
    }

    event.preventDefault();

    if (action === "toggle-row" && row) {
      const collapsed = row.classList.toggle("is-collapsed");
      button.setAttribute("aria-expanded", String(!collapsed));
      return;
    }
    if (action === "add") {
      const repeater = button.closest(".dx-repeater");
      const index = parseInt(repeater.dataset.next, 10) || 0;
      repeater.dataset.next = index + 1;
      const html = repeater.querySelector(":scope > template").innerHTML.replace(/__i__/g, String(index));
      repeater.querySelector(":scope > .dx-rows").insertAdjacentHTML("beforeend", html);
      const newRow = repeater.querySelector(":scope > .dx-rows > .dx-row:last-child");
      if (newRow) {
        const firstField = newRow.querySelector("input, textarea, select");
        if (firstField) firstField.focus();
      }
      markDirty();
      return;
    }
    if (action === "remove" && row) {
      row.remove();
      markDirty();
      return;
    }
    if (action === "up" && row && row.previousElementSibling) {
      row.parentNode.insertBefore(row, row.previousElementSibling);
      markDirty();
      return;
    }
    if (action === "down" && row && row.nextElementSibling) {
      row.parentNode.insertBefore(row.nextElementSibling, row);
      markDirty();
      return;
    }

    const picker = button.closest(".dx-image");
    if (!picker) return;
    const input = picker.querySelector("input[type=hidden]");
    const preview = picker.querySelector(".dx-image__preview");

    if (action === "image-reset") {
      input.value = picker.dataset.default || "";
      preview.src = picker.dataset.defaultUrl || "";
      input.dispatchEvent(new Event("change", { bubbles: true }));
      return;
    }
    if (action === "image" && window.wp && wp.media) {
      const frame = wp.media({ title: button.textContent, library: { type: "image" }, multiple: false });
      frame.on("select", function () {
        const attachment = frame.state().get("selection").first().toJSON();
        input.value = attachment.id;
        preview.src = attachment.sizes && attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url;
        input.dispatchEvent(new Event("change", { bubbles: true }));
      });
      frame.open();
    }
  });
})();
