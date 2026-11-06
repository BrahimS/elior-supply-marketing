/* Dotalix — "Accueil" admin screen: repeaters and media pickers. */
(function () {
  "use strict";

  function rowTitle(row) {
    var input = row.querySelector(".dx-row__fields input[type=text], .dx-row__fields textarea");
    var title = row.querySelector(".dx-row__title");
    if (input && title && input.value.trim()) title.textContent = input.value.trim();
  }

  document.addEventListener("input", function (event) {
    var row = event.target.closest(".dx-row");
    if (row) rowTitle(row);
  });

  document.addEventListener("click", function (event) {
    var button = event.target.closest("[data-dx]");
    if (!button) return;
    var action = button.dataset.dx;
    var row = button.closest(".dx-row");

    if (action === "confirm") {
      if (!window.confirm(button.dataset.confirm)) event.preventDefault();
      return;
    }

    event.preventDefault();

    if (action === "add") {
      var repeater = button.closest(".dx-repeater");
      var index = parseInt(repeater.dataset.next, 10) || 0;
      repeater.dataset.next = index + 1;
      var html = repeater.querySelector(":scope > template").innerHTML.replace(/__i__/g, String(index));
      repeater.querySelector(":scope > .dx-rows").insertAdjacentHTML("beforeend", html);
      return;
    }
    if (action === "remove" && row) {
      row.remove();
      return;
    }
    if (action === "up" && row && row.previousElementSibling) {
      row.parentNode.insertBefore(row, row.previousElementSibling);
      return;
    }
    if (action === "down" && row && row.nextElementSibling) {
      row.parentNode.insertBefore(row.nextElementSibling, row);
      return;
    }

    var picker = button.closest(".dx-image");
    if (!picker) return;
    var input = picker.querySelector("input[type=hidden]");
    var preview = picker.querySelector(".dx-image__preview");

    if (action === "image-reset") {
      input.value = picker.dataset.default || "";
      preview.src = picker.dataset.defaultUrl || "";
      return;
    }
    if (action === "image" && window.wp && wp.media) {
      var frame = wp.media({ title: button.textContent, library: { type: "image" }, multiple: false });
      frame.on("select", function () {
        var attachment = frame.state().get("selection").first().toJSON();
        input.value = attachment.id;
        preview.src = (attachment.sizes && attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url);
      });
      frame.open();
    }
  });
})();
