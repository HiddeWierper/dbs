// function enforceMinMax(el) {
//   if (el.value != "") {
//     if (parseInt(el.value) < parseInt(el.min)) {
//       el.value = el.min;
//     }
//     if (parseInt(el.value) > parseInt(el.max)) {
//       el.value = el.max;
//     }
//   }
// }
// // Animated text typing effect
// // Gebruik de config uit window.siteConfig
// const phrases = [window.siteConfig?.sitename || "Mijn Website"];
// let i = 0,
//   currentPhrase = "";
// const el = document.getElementById("animatedText");

// function typeText(text, index = 0) {
//   if (index < text.length) {
//     currentPhrase = text.substring(0, index + 1);
//     el.innerHTML = currentPhrase;
//     setTimeout(() => typeText(text, index + 1), Math.random() * 40 + 40);
//   } else {
//     setTimeout(() => {
//       el.style.backgroundColor = "rgba(91, 212, 125, 0.2)";
//       el.style.padding = "0.1em 0.3em";
//       el.style.borderRadius = "0.1em";
//       el.style.transition = "all 0.3s ease";

//       setTimeout(() => {
//         el.style.opacity = "0";
//         el.style.transform = "scale(0.95)";
//         el.style.transition = "opacity 0.4s ease, transform 0.4s ease";

//         setTimeout(() => {
//           el.style.backgroundColor = "transparent";
//           el.style.padding = "0";
//           el.style.borderRadius = "0";

//           i = (i + 1) % phrases.length;

//           el.textContent = "";
//           el.style.opacity = "1";
//           el.style.transform = "scale(1)";

//           setTimeout(() => typeText(phrases[i]), 300);
//         }, 400);
//       }, 600);
//     }, 2700);
//   }
// }
// typeText(phrases[0]);

// // --- PAGE TRANSITION LOGIC ---
// const landing = document.getElementById("landing");
// const form = document.getElementById("page2");
// let isAnimating = false;
// let isScrollingTextarea = false;
// let currentPage = window.location.hash === "#page2" ? 1 : 0;

// // Helper to set page state
// function setPage(pageIndex, animate = true) {
//   if (pageIndex === 1) {
//     landing.classList.add("slide-up");
//     form.classList.add("slide-up");
//     // Remove fade-in in case of quick back-and-forth
//     form.classList.remove("fade-in");
//     if (animate) window.location.hash = "page2";
//     // Add fade-in after a delay (e.g. 400ms)
//     setTimeout(() => {
//       form.classList.add("fade-in");
//     }, 1000); // adjust to match your slide duration
//   } else {
//     landing.classList.remove("slide-up");
//     form.classList.remove("slide-up");
//     form.classList.remove("fade-in");
//     if (animate) window.location.hash = "";
//   }
//   currentPage = pageIndex;
// }

// // Scroll handler (mouse and touch)
// function handlePageChange(direction) {
//   if (isAnimating) return;
//   const nextPage = Math.min(Math.max(currentPage + direction, 0), 1);
//   if (nextPage === currentPage) return;
//   isAnimating = true;
//   setPage(nextPage, true);
//   setTimeout(() => {
//     isAnimating = false;
//   }, 500);
// }

// // Touch swipe
// let touchStartY = null;
// window.addEventListener("touchstart", function (e) {
//   if (e.touches.length === 1) touchStartY = e.touches[0].clientY;
// });
// window.addEventListener("touchend", function (e) {
//   if (touchStartY === null) return;
//   const deltaY = touchStartY - e.changedTouches[0].clientY;
//   if (Math.abs(deltaY) > 50) {
//     handlePageChange(deltaY > 0 ? 1 : -1);
//   }
//   touchStartY = null;
// });

// // Hash navigation (browser back/forward)
// window.addEventListener("hashchange", function () {
//   const page = window.location.hash === "#page2" ? 1 : 0;
//   setPage(page, false);
// });

// // On load, sync to hash and handle UI logic
// document.addEventListener("DOMContentLoaded", function () {
//   // Password protection toggle
//   const passwordProtect = document.getElementById("password-protect");
//   if (passwordProtect) {
//     passwordProtect.addEventListener("change", function () {
//       const passwordField = document.getElementById("password-field");
//       if (this.checked) {
//         passwordField.classList.remove("hidden");
//       } else {
//         passwordField.classList.add("hidden");
//       }
//     });
//   }

//   // Back to top button
//   const backToTop = document.getElementById("backToTop");
//   if (backToTop) {
//     backToTop.addEventListener("click", function () {
//       handlePageChange(-1);
//     });
//   }

//   // Sync to hash on load
//   setPage(window.location.hash === "#page2" ? 1 : 0, false);

//   // Auto scroll to next page after 4 seconds on first visit
//   if (currentPage === 0) {
//     setTimeout(() => {
//       if (currentPage === 0 && !isAnimating) {
//         handlePageChange(1);
//       }
//     }, 1300);
//   }

//   // Textarea focus and scroll
//   const textarea = document.querySelector("textarea");
//   if (textarea) {
//     textarea.addEventListener("focus", () => {
//       // When textarea is focused, we want to disable page transitions
//       isAnimating = true;
//     });

//     textarea.addEventListener("blur", () => {
//       // When textarea loses focus, re-enable page transitions
//       isAnimating = false;
//       isScrollingTextarea = false;
//     });

//     // Prevent scroll events from bubbling up when inside textarea
//     textarea.addEventListener("wheel", (e) => {
//       // Check if content needs scrolling
//       const isAtTop = textarea.scrollTop === 0;
//       const isAtBottom =
//         textarea.scrollTop + textarea.clientHeight >= textarea.scrollHeight;

//       // If we're not at the edges, or if we are but scrolling in the right direction
//       if (
//         (e.deltaY > 0 && !isAtBottom) || // Scrolling down and not at bottom
//         (e.deltaY < 0 && !isAtTop) // Scrolling up and not at top
//       ) {
//         e.stopPropagation(); // Stop event from triggering page transition
//         isScrollingTextarea = true;
//       } else {
//         isScrollingTextarea = false;
//       }
//     });

//     // Prevent keyboard events from triggering unwanted actions
//     textarea.addEventListener("keydown", (e) => {
//       if (e.key !== "Tab") {
//         e.stopPropagation();
//       }
//     });

//     // Add a small delay after scrolling inside textarea before allowing page transitions
//     textarea.addEventListener("scroll", () => {
//       isScrollingTextarea = true;
//       clearTimeout(textarea.scrollTimer);
//       textarea.scrollTimer = setTimeout(() => {
//         isScrollingTextarea = false;
//       }, 200); // 200ms delay
//     });
//   }
// });

// function showInfoModal(type) {
//   const modal = document.getElementById("infoModal");
//   const content = document.getElementById("infoContent");

//   const infoData = {
//     error: {
//       title: "Error Alert Usage",
//       code: `showErrorAlert('Your error message here');`,
//       description:
//         "Gebruikt voor het tonen van foutmeldingen aan de gebruiker. Ideaal voor validatie errors of systeemfouten.",
//     },
//     success: {
//       title: "Success Alert Usage",
//       code: `showSuccessAlert('Your success message here');`,
//       description:
//         "Gebruikt voor het tonen van succesmeldingen. Perfect voor bevestigingen van acties zoals opslaan, verzenden, etc.",
//     },
//     danger: {
//       title: "Danger Modal Usage",
//       code: `showDangerAlert('Your danger message here');`,
//       description:
//         "Gebruikt voor belangrijke waarschuwingen of gevaarlijke acties. Trekt extra aandacht van de gebruiker.",
//     },
//   };

//   const info = infoData[type];
//   content.innerHTML = `
//         <div class="mb-4">
//             <h4 class="font-semibold text-[#00faa0] mb-2">${info.title}</h4>
//             <p class="text-sm mb-3">${info.description}</p>
//         </div>
//         <div class="bg-[#f8f9fa] dark:bg-[#2a2a42] rounded-lg p-4 border border-[#9f9ab1]/20">
//             <div class="text-xs text-[#9f9ab1] mb-2">JavaScript Code:</div>
//             <code class="text-sm font-mono text-[#3a3a52] dark:text-white">${info.code}</code>
//         </div>
//     `;

//   modal.classList.remove("hidden");
//   modal.classList.add("flex");
// }

// function closeInfoModal() {
//   const modal = document.getElementById("infoModal");
//   modal.classList.add("hidden");
//   modal.classList.remove("flex");
// }

// // Sluit modal bij klik buiten de modal
// document.getElementById("infoModal").addEventListener("click", function (e) {
//   if (e.target === this) {
//     closeInfoModal();
//   }
// });
