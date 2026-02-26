const toggle = document.getElementById("darkModeToggle");
const header = document.getElementById("header");
const r = document.documentElement;

// Initialize dark mode based on localStorage or system preference
document.documentElement.classList.toggle(
  "dark",
  localStorage.theme === "dark" ||
    (!("theme" in localStorage) &&
      window.matchMedia("(prefers-color-scheme: dark)").matches)
);

// Update header background and button text based on current theme
updateHeaderAppearance();

// Toggle dark/light mode on button click
toggle.addEventListener("click", function () {
  toggleDarkMode();
});

// Ctrl + D shortcut is now handled by shortcuts.js system

function toggleDarkMode() {
  if (document.documentElement.classList.contains("dark")) {
    // Switch to light mode
    document.documentElement.classList.remove("dark");
    localStorage.theme = "light";
  } else {
    // Switch to dark mode
    document.documentElement.classList.add("dark");
    localStorage.theme = "dark";
  }

  updateHeaderAppearance();
}

function updateHeaderAppearance() {
  if (document.documentElement.classList.contains("dark")) {
    toggle.innerHTML = '<i class="day-icons">&#xf0599</i>';
    r.style.setProperty("--variable-color", "invert(1)");
  } else {
    toggle.innerHTML = '<i class="day-icons">&#xf0f67</i>';
    r.style.setProperty("--variable-color", "invert(0)");
  }
  // No need to manually update calendar picker - CSS handles it automatically
}
function copyToClipboard(id) {
  const element = document.getElementById(id);
  if (element) {
    const text = element.innerText || element.value;
    if (navigator.clipboard) {
      navigator.clipboard
        .writeText(text)
        .then(() => {
          showSuccessAlert("Copied to clipboard!");
        })
        .catch(() => {
          showErrorAlert("Copy failed!");
        });
    } else {
      // Fallback voor oude browsers
      const tempInput = document.createElement("input");
      tempInput.value = text;
      document.body.appendChild(tempInput);
      tempInput.select();
      document.execCommand("copy");
      document.body.removeChild(tempInput);
      showSuccessAlert("Copied to clipboard!");
    }
  }
}

$(document).ready(function () {
  // Enable inline editing for version badge
  const versionBadge = document.getElementById("versionBadge");
  if (versionBadge) {
    versionBadge.setAttribute("contenteditable", "true");
    versionBadge.style.cursor = "pointer";
    versionBadge.addEventListener("click", function () {
      this.focus();
      document.execCommand("selectAll", false, null);
    });

    let originalVersion = "";

    $(versionBadge).on("focus", function () {
      originalVersion = $(this).text();
      $(this).css("border", "2px solid #00faa0");
    });

    $(versionBadge).on("blur", function () {
      let $badge = $(this);
      let newVersion = $badge.text().trim();
      $badge.css("border", "none");

      // Validate version format
      if (!newVersion.match(/^v?\d+\.\d+(\.\d+)?$/)) {
        showErrorAlert(
          "Invalid version format. Use format: v1.2.3, 1.2.3, v1.0, or 1.0",
          "error"
        );
        $badge.text(originalVersion); // alleen bij fout terugzetten
        return;
      }

      // Ensure version starts with 'v'
      if (!newVersion.startsWith("v")) {
        newVersion = "v" + newVersion;
        $badge.text(newVersion);
      }

      if (newVersion !== originalVersion) {
        // Save via AJAX
        $.ajax({
          url: $("body").data("basepath") + "/api/update_version.php",
          method: "POST",
          contentType: "application/json",
          data: JSON.stringify({ version: newVersion }),
          success: function (response) {
            showSuccessAlert(
              "Version " + newVersion + " saved successfully!",
              "success"
            );
            originalVersion = newVersion; // update pas NA succesvolle save!
          },
          error: function (xhr) {
            let error = "Failed to save version";
            try {
              const response = JSON.parse(xhr.responseText);
              error = response.error || error;
              if (response.details) {
                console.error("Version update error details:", response.details);
              }
              // Show backend error message in alert
              showErrorAlert(error);
            } catch (e) {
              showErrorAlert("error");
            }
            console.error("Version update AJAX error", xhr);
            $badge.text(originalVersion); // alleen bij fout terugzetten
          },
        });
      }
    });

    $(versionBadge).on("keydown", function (e) {
      if (e.key === "Enter") {
        e.preventDefault();
        $(this).blur(); // Trigger the blur event to save
      }
    });
  }
});

// Helper function to select all text

document.addEventListener("DOMContentLoaded", () => {
  const versionEl = document.querySelector("#version-badge");

  // Alleen als ingelogd met Google
  if (versionEl && versionEl.isContentEditable) {
    versionEl.addEventListener("blur", async () => {
      const newVersion = versionEl.textContent.trim();

      try {
        const res = await fetch("/api/update_version.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ version: newVersion }),
        });

        const data = await res.json();

        if (!res.ok || !data.success) {
          showErrorAlert("Er ging iets mis bij het opslaan van de versie.");
          if (data.details) {
            console.error("Version update error details:", data.details);
          }
        } else {
          showSuccessAlert(`Versie succesvol bijgewerkt naar ${data.version}`);
        }
      } catch (err) {
        console.error(err);
        showErrorAlert("Kon geen verbinding maken met de server.");
      }
    });
  }
});
