  const toggle = document.getElementById("darkModeToggle");
  const r = document.documentElement;

  const isDark = localStorage.theme === "dark" ||
    (!("theme" in localStorage) &&
      window.matchMedia("(prefers-color-scheme: dark)").matches);

  if (isDark) {
    document.documentElement.classList.add("dark");
    document.body.classList.add("dark");
  }

  updateHeaderAppearance();

  if (toggle) {
    toggle.addEventListener("click", function () {
      toggleDarkMode();
    });
  }

  document.addEventListener("keydown", function (e) {
    if (e.ctrlKey && e.key === "d") {
      e.preventDefault();
      toggleDarkMode();
    }
  });

  function toggleDarkMode() {
    if (document.documentElement.classList.contains("dark")) {
      document.documentElement.classList.remove("dark");
      document.body.classList.remove("dark");
      localStorage.theme = "light";
    } else {
      document.documentElement.classList.add("dark");
      document.body.classList.add("dark");
      localStorage.theme = "dark";
    }

    updateHeaderAppearance();
  }

  function updateHeaderAppearance() {
    if (!toggle) return;
    
    if (document.documentElement.classList.contains("dark")) {
      toggle.innerHTML = '<i class="day-icons">&#xf0599</i>';
      r.style.setProperty("--variable-color", "invert(1)");
    } else {
      toggle.innerHTML = '<i class="day-icons">&#xf0f67</i>';
      r.style.setProperty("--variable-color", "invert(0)");
    }
  }
