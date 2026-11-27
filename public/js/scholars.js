(function () {
    "use strict";

    var sidebar = document.getElementById("scholarsSidebar");
    var overlay = document.getElementById("sidebarOverlay");
    var toggle = document.getElementById("sidebarToggle");
    var navbar = document.querySelector("nav.navbar");

    if (!sidebar || !overlay || !toggle) {
        return;
    }

    function updateOffset() {
        var bottom = navbar
            ? Math.round(navbar.getBoundingClientRect().bottom)
            : 0;
        document.documentElement.style.setProperty(
            "--scholars-offset",
            Math.max(0, bottom) + "px",
        );
    }

    function isOpen() {
        return sidebar.classList.contains("open");
    }

    function setOpen(open) {
        if (open) {
            updateOffset();
        }

        sidebar.classList.toggle("open", open);
        overlay.classList.toggle("is-visible", open);
        toggle.setAttribute("aria-expanded", String(open));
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

    window.addEventListener(
        "scroll",
        function () {
            if (isOpen()) {
                updateOffset();
            }
        },
        { passive: true },
    );

    window.addEventListener("resize", function () {
        if (isOpen()) {
            updateOffset();
        }
    });
})();
