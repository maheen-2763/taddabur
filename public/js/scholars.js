(function () {
    "use strict";

    var sidebar = document.getElementById("scholarsSidebar");
    var overlay = document.getElementById("sidebarOverlay");
    var toggle = document.getElementById("sidebarToggle");

    if (!sidebar || !overlay || !toggle) {
        return;
    }

    function setOpen(isOpen) {
        sidebar.classList.toggle("open", isOpen);
        overlay.classList.toggle("is-visible", isOpen);
        toggle.setAttribute("aria-expanded", String(isOpen));
    }

    toggle.addEventListener("click", function () {
        setOpen(true);
    });
    overlay.addEventListener("click", function () {
        setOpen(false);
    });

    sidebar.addEventListener("click", function (event) {
        if (event.target.closest("a")) {
            setOpen(false);
        }
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            setOpen(false);
        }
    });
})();
