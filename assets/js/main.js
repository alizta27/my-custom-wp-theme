// document.addEventListener("DOMContentLoaded", function () {
//   // Only run on desktop (sidebar is hidden on mobile via CSS)
//   if (window.innerWidth < 1024) return;
//   if (!window.growreachTOC || !window.growreachTOC.length) return;
//   const sidebar = document.getElementById("toc-sidebar");
//   if (!sidebar) return;

//   // Build the sidebar TOC from the data PHP injected
//   const label = document.createElement("p");
//   label.className = "toc-sidebar-label";
//   label.textContent = "In this article";
//   sidebar.appendChild(label);

//   const ol = document.createElement("ol");
//   window.growreachTOC.forEach(function (item) {
//     const li = document.createElement("li");
//     const text =
//       item.text.length > 55 ? item.text.slice(0, 55) + "…" : item.text;
//     li.innerHTML = '<a href="#' + item.id + '">' + text + "</a>";
//     ol.appendChild(li);
//   });
//   sidebar.appendChild(ol);

//   // Smooth scroll on TOC link click
//   sidebar.querySelectorAll("a").forEach(function (link) {
//     link.addEventListener("click", function (e) {
//       e.preventDefault();
//       const target = document.getElementById(
//         link.getAttribute("href").slice(1),
//       );
//       if (target) {
//         target.scrollIntoView({ behavior: "smooth", block: "start" });
//       }
//     });
//   });

//   // Active section highlight as user scrolls
//   const headings = document.querySelectorAll(".learn-content h2[id]");
//   if (!headings.length) return;

//   const observer = new IntersectionObserver(
//     function (entries) {
//       entries.forEach(function (entry) {
//         const id = entry.target.getAttribute("id");
//         const link = sidebar.querySelector('a[href="#' + id + '"]');
//         if (!link) return;
//         const li = link.parentElement;
//         if (entry.isIntersecting) {
//           // Remove active from all, set on this one
//           sidebar.querySelectorAll("li").forEach(function (el) {
//             el.classList.remove("active");
//           });
//           li.classList.add("active");
//         }
//       });
//     },
//     {
//       rootMargin: "-10% 0px -80% 0px", // trigger when heading is near top of viewport
//     },
//   );

//   headings.forEach(function (h) {
//     observer.observe(h);
//   });
// });
